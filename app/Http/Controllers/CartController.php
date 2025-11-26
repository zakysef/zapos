<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Display shopping cart
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = $this->calculateCartTotal($cart);

        return view('customer.cart', compact('cart', 'total'));
    }

    /**
     * Add product to cart
     */
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validate stock availability
        if ($product->stock < 1) {
            return redirect()->back()->with('error', 'Produk tidak tersedia');
        }

        $cart = session()->get('cart', []);

        // Check if product already in cart
        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] >= $product->stock) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi');
            }
            $cart[$id]['quantity']++;
        } else {
            // Use discounted price if available
            $price = $product->has_discount ? $product->discounted_price : $product->price;

            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $price,
                'original_price' => $product->price,
                'has_discount' => $product->has_discount,
                'image' => $product->image,
                'quantity' => 1,
                'stock' => $product->stock
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return response()->json([
                'success' => false,
                'message' => 'Item tidak ditemukan'
            ]);
        }

        $product = Product::find($id);
        $quantity = $request->quantity;

        // Validate stock
        if ($quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi'
            ]);
        }

        // Remove item if quantity less than 1
        if ($quantity < 1) {
            unset($cart[$id]);
        } else {
            $cart[$id]['quantity'] = $quantity;
        }

        session()->put('cart', $cart);

        // Calculate new totals
        $total = $this->calculateCartTotal($cart);
        $subtotal = isset($cart[$id]) ? $cart[$id]['price'] * $cart[$id]['quantity'] : 0;

        return response()->json([
            'success' => true,
            'subtotal' => number_format($subtotal, 0, ',', '.'),
            'total' => number_format($total, 0, ',', '.')
        ]);
    }

    /**
     * Remove item from cart
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang');
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Keranjang dikosongkan');
    }

    /**
     * Show checkout page for regular cart
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.cart')->with('error', 'Keranjang kosong');
        }

        $total = $this->calculateCartTotal($cart);
        $setting = Setting::getSettings();

        return view('customer.checkout', compact('cart', 'total', 'setting'));
    }

    /**
     * Process regular cart checkout
     */
    public function processCheckout(Request $request)
    {
        return $this->handleCheckoutProcess($request, 'cart', 'customer.cart');
    }

    /**
     * Direct checkout - add single product and go to checkout
     */
    public function directCheckout($id)
    {
        try {
            $product = Product::findOrFail($id);

            if ($product->stock < 1) {
                return redirect()->back()->with('error', 'Produk tidak tersedia');
            }

            // Use discounted price if available
            $price = $product->has_discount ? $product->discounted_price : $product->price;

            // Create temporary cart for direct checkout
            $directCart = [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $price,
                    'original_price' => $product->price,
                    'has_discount' => $product->has_discount,
                    'image' => $product->image,
                    'quantity' => 1,
                    'stock' => $product->stock
                ]
            ];

            // Store in separate session key
            session()->put('direct_cart', $directCart);

            Log::info('Direct checkout initiated', [
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'product_name' => $product->name
            ]);

            return redirect()->route('customer.checkout.direct.view')
                ->with('success', 'Silakan pilih metode pembayaran');
        } catch (\Exception $e) {
            Log::error('Direct checkout error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'product_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses produk');
        }
    }

    /**
     * Show checkout page for direct checkout
     */
    public function directCheckoutView()
    {
        $cart = session()->get('direct_cart', []);

        if (empty($cart)) {
            Log::warning('Direct checkout view accessed without direct_cart', [
                'user_id' => auth()->id(),
                'session_id' => session()->getId()
            ]);

            return redirect()->route('customer.products')
                ->with('error', 'Tidak ada produk untuk checkout');
        }

        $total = $this->calculateCartTotal($cart);
        $setting = Setting::getSettings();

        Log::info('Direct checkout view loaded', [
            'user_id' => auth()->id(),
            'cart_items' => count($cart),
            'total' => $total
        ]);

        return view('customer.checkout', compact('cart', 'total', 'setting'));
    }

    /**
     * Process direct checkout
     */
    public function processDirectCheckout(Request $request)
    {
        // Log the request for debugging
        Log::info('Direct checkout process started', [
            'user_id' => auth()->id(),
            'has_direct_cart' => session()->has('direct_cart'),
            'payment_method' => $request->input('payment_method')
        ]);

        // Check if direct_cart exists
        if (!session()->has('direct_cart')) {
            Log::warning('Direct checkout attempted without direct_cart session', [
                'user_id' => auth()->id()
            ]);

            return redirect()->route('customer.products')
                ->with('error', 'Sesi checkout habis. Silakan coba lagi.');
        }

        return $this->handleCheckoutProcess($request, 'direct_cart', 'customer.products');
    }

    /**
     * Handle checkout process for both regular and direct checkout
     * 
     * @param Request $request
     * @param string $cartSessionKey - Session key for cart ('cart' or 'direct_cart')
     * @param string $redirectOnError - Route name to redirect on error
     * @return \Illuminate\Http\RedirectResponse
     */
    private function handleCheckoutProcess(Request $request, $cartSessionKey, $redirectOnError)
    {
        // Validate payment method
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,transfer,card,ewallet'
        ], [
            'payment_method.required' => 'Silakan pilih metode pembayaran',
            'payment_method.in' => 'Metode pembayaran tidak valid'
        ]);

        // Get cart from session
        $cart = session()->get($cartSessionKey, []);

        if (empty($cart)) {
            return redirect()->route($redirectOnError)->with('error', 'Keranjang kosong');
        }

        // Get settings for tax
        $setting = Setting::getSettings();
        $taxRate = $setting->tax_rate ?? 0;

        // Calculate totals
        $subtotal = $this->calculateCartTotal($cart);
        $discountAmount = 0;
        $taxAmount = ($subtotal - $discountAmount) * ($taxRate / 100);
        $total = $subtotal - $discountAmount + $taxAmount;

        // Map payment method to database enum
        $paymentMethod = $this->mapPaymentMethod($validated['payment_method']);

        // Use database transaction for data consistency
        DB::beginTransaction();

        try {
            // Validate stock availability before creating transaction
            foreach ($cart as $item) {
                $product = Product::lockForUpdate()->find($item['id']);

                if (!$product || $product->stock < $item['quantity']) {
                    DB::rollBack();
                    return redirect()->back()
                        ->with('error', "Stok {$item['name']} tidak mencukupi")
                        ->withInput();
                }
            }

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'transaction_code' => Transaction::generateCode(),
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'total_amount' => $total,
                'manual_discount_percent' => 0,
                'paid_amount' => 0, // Will be set by cashier upon confirmation
                'change_amount' => 0,
                'payment_method' => $paymentMethod,
                'status' => 'pending' // Pending until cashier confirms
            ]);

            // Create transaction details and update stock
            foreach ($cart as $item) {
                // Create transaction detail
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);

                // Decrease product stock
                $product = Product::find($item['id']);
                if ($product) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            // Clear cart from session
            session()->forget($cartSessionKey);

            DB::commit();

            // Log successful checkout
            Log::info('Customer checkout successful', [
                'transaction_id' => $transaction->id,
                'transaction_code' => $transaction->transaction_code,
                'user_id' => auth()->id(),
                'total_amount' => $total
            ]);

            // Redirect to order detail page
            return redirect()->route('customer.order.show', $transaction->id)
                ->with('success', 'Pesanan berhasil dibuat. Menunggu konfirmasi pembayaran dari kasir.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout Error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'cart' => $cart,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.')
                ->withInput();
        }
    }

    /**
     * Calculate total from cart items
     * 
     * @param array $cart
     * @return float
     */
    private function calculateCartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    /**
     * Map frontend payment method to database enum
     * 
     * @param string $method
     * @return string
     */
    private function mapPaymentMethod($method)
    {
        $mapping = [
            'cash' => 'cash',
            'transfer' => 'debit',
            'card' => 'credit',
            'ewallet' => 'qris'
        ];

        return $mapping[$method] ?? 'cash';
    }
}
