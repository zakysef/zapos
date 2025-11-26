<?php
// app/Http/Controllers/Cashier/PosController.php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Setting;
use App\Services\PromotionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->get();

        $categories = \App\Models\Category::has('products')->get();
        $setting = Setting::getSettings();
        $taxRate = (float) $setting->tax_rate;

        return view('cashier.pos', compact('products', 'categories', 'taxRate'));
    }

    public function scanBarcode(Request $request)
    {
        $product = Product::where('barcode', $request->barcode)
            ->where('stock', '>', 0)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan atau stok habis!'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'cart' => 'required|string',
            'payment_method' => 'required|in:cash,debit,credit,ewallet',
            'paid' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);

        DB::beginTransaction();
        try {
            $setting = Setting::getSettings();
            $promotionService = new PromotionService();

            $cart = json_decode($validated['cart'], true);
            if (!is_array($cart) || empty($cart)) {
                throw new \Exception('Keranjang kosong.');
            }

            $items = [];

            // Validate and prepare cart items
            foreach ($cart as $item) {
                $product = Product::findOrFail($item['id']);
                $qty = (int) ($item['qty'] ?? 0);

                if ($qty < 1) {
                    throw new \Exception('Kuantitas tidak valid.');
                }

                if ($product->stock < $qty) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi!");
                }

                $items[] = [
                    'id' => $product->id,
                    'product' => $product,
                    'quantity' => $qty,
                    'price' => $item['price'] ?? $product->price, // Use cart price (might be discounted)
                    'qty' => $qty,
                ];
            }

            // Apply promotions
            $manualDiscountPercent = (float) ($validated['discount'] ?? 0);
            $promotionResult = $promotionService->applyPromotions($items, $manualDiscountPercent);

            // Calculate final amounts
            $finalCalc = $promotionService->calculateFinalAmount(
                $promotionResult['subtotal'],
                $promotionResult['total_discount'],
                (float) $setting->tax_rate
            );

            $total = $finalCalc['total'];

            // Validate payment (for cash)
            $paid = (float) ($validated['paid'] ?? 0);
            $method = $validated['payment_method'] === 'ewallet' ? 'qris' : $validated['payment_method'];
            if ($method === 'cash') {
                if ($paid < $total) {
                    throw new \Exception('Pembayaran kurang dari total belanja!');
                }
            } else {
                $paid = $total; // non-cash assumed paid exact
            }

            $change = max(0, $paid - $total);

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'transaction_code' => Transaction::generateCode(),
                'subtotal' => $finalCalc['subtotal'],
                'discount_amount' => $finalCalc['discount'],
                'tax_amount' => $finalCalc['tax'],
                'total_amount' => $total,
                'manual_discount_percent' => $manualDiscountPercent,
                'applied_promotions' => json_encode($promotionResult['applied_promotions']),
                'payment_method' => $method,
                'paid_amount' => $paid,
                'change_amount' => $change,
                'status' => 'completed',
            ]);

            // Create transaction details and update stock
            foreach ($items as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);

                // Update stock
                $item['product']->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return redirect()->route('cashier.pos.receipt', $transaction->id)
                ->with('success', 'Transaksi berhasil!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['checkout' => $e->getMessage()]);
        }
    }

    public function receipt($id)
    {
        $transaction = Transaction::with(['details.product', 'user'])
            ->findOrFail($id);

        $setting = Setting::getSettings();

        return view('cashier.pos.receipt', compact('transaction', 'setting'));
    }

    public function transactions()
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('cashier.transactions.index', compact('transactions'));
    }

    public function showTransaction($id)
    {
        $transaction = Transaction::with('details.product')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('cashier.transactions.show', compact('transaction'));
    }
}
