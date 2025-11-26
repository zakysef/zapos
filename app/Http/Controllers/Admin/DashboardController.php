<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Statistik hari ini
        $todaySales = Transaction::whereDate('created_at', today())->sum('total_amount');
        $todayTransactions = Transaction::whereDate('created_at', today())->count();
        $todayProducts = Transaction::whereDate('created_at', today())
            ->with('details')
            ->get()
            ->pluck('details')
            ->flatten()
            ->sum('quantity');

        // Statistik bulan ini
        $monthlySales = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        // Total produk
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<=', 10)->count();

        // Total users
        $totalCashiers = User::where('role', 'cashier')->count();

        // Produk terlaris (bulan ini)
        $topProducts = Transaction::whereMonth('created_at', now()->month)
            ->with('details.product.category')
            ->get()
            ->pluck('details')
            ->flatten()
            ->groupBy('product_id')
            ->map(function ($group) {
                $product = $group->first()->product;
                if ($product) {
                    $product->total_sold = $group->sum('quantity');
                    $product->total_sales = $group->sum('subtotal');
                }
                return $product;
            })
            ->filter()
            ->sortByDesc('total_sold')
            ->take(5)
            ->values();

        // Transaksi terbaru
        $recentTransactions = Transaction::with('user', 'details.product')
            ->latest()
            ->take(10)
            ->get();

        // Data untuk grafik penjualan berdasarkan filter
        $chartFilter = $request->get('chart_filter', 'this_month');
        $salesChart = $this->getChartData($chartFilter);

        return view('admin.dashboard', compact(
            'todaySales',
            'todayTransactions',
            'todayProducts',
            'monthlySales',
            'totalProducts',
            'lowStockProducts',
            'totalCashiers',
            'topProducts',
            'recentTransactions',
            'salesChart',
            'chartFilter'
        ));
    }

    private function getChartData($filter)
    {
        $salesChart = [];

        switch ($filter) {
            case 'this_month':
                // Data 30 hari terakhir (bulan ini)
                for ($i = 29; $i >= 0; $i--) {
                    $date = Carbon::today()->subDays($i);
                    $salesChart[] = [
                        'date' => $date->format('Y-m-d'),
                        'label' => $date->format('d M'),
                        'total' => Transaction::whereDate('created_at', $date)->sum('total_amount')
                    ];
                }
                break;

            case 'last_month':
                // Data bulan lalu (30 hari)
                $startLastMonth = Carbon::now()->subMonth()->startOfMonth();
                $endLastMonth = Carbon::now()->subMonth()->endOfMonth();
                $days = $startLastMonth->diffInDays($endLastMonth) + 1;

                for ($i = 0; $i < $days; $i++) {
                    $date = $startLastMonth->copy()->addDays($i);
                    $salesChart[] = [
                        'date' => $date->format('Y-m-d'),
                        'label' => $date->format('d M'),
                        'total' => Transaction::whereDate('created_at', $date)->sum('total_amount')
                    ];
                }
                break;

            case 'last_3_months':
                // Data 90 hari terakhir (3 bulan)
                for ($i = 89; $i >= 0; $i--) {
                    $date = Carbon::today()->subDays($i);
                    $salesChart[] = [
                        'date' => $date->format('Y-m-d'),
                        'label' => $date->format('d M'),
                        'total' => Transaction::whereDate('created_at', $date)->sum('total_amount')
                    ];
                }
                break;

            default:
                // Default: 7 hari terakhir
                for ($i = 6; $i >= 0; $i--) {
                    $date = Carbon::today()->subDays($i);
                    $salesChart[] = [
                        'date' => $date->format('Y-m-d'),
                        'label' => $date->format('d M'),
                        'total' => Transaction::whereDate('created_at', $date)->sum('total_amount')
                    ];
                }
        }

        return $salesChart;
    }

    /**
     * Display pending customer orders
     */
    public function pendingOrders()
    {
        $pendingOrders = Transaction::where('status', 'pending')
            ->with('user', 'details.product')
            ->latest()
            ->paginate(15);

        return view('admin.pending-orders', compact('pendingOrders'));
    }

    /**
     * Confirm customer payment
     */
    public function confirmPayment(Request $request, $id)
    {
        try {
            $transaction = Transaction::with(['user', 'details.product'])->findOrFail($id);

            // Check if already processed
            if ($transaction->status !== 'pending') {
                return redirect()->back()
                    ->with('error', 'Pesanan sudah diproses sebelumnya');
            }

            // Validate payment amount for cash transactions
            if ($transaction->payment_method === 'cash') {
                $request->validate([
                    'paid_amount' => 'required|numeric|min:' . $transaction->total_amount
                ], [
                    'paid_amount.required' => 'Jumlah pembayaran harus diisi',
                    'paid_amount.numeric' => 'Jumlah pembayaran harus berupa angka',
                    'paid_amount.min' => 'Jumlah pembayaran tidak boleh kurang dari total'
                ]);

                $paidAmount = $request->paid_amount;
                $changeAmount = $paidAmount - $transaction->total_amount;

                $transaction->update([
                    'paid_amount' => $paidAmount,
                    'change_amount' => $changeAmount,
                    'status' => 'completed',
                    'confirmed_at' => now(),
                    'confirmed_by' => auth()->id()
                ]);
            } else {
                // For non-cash payments, just mark as completed
                $transaction->update([
                    'paid_amount' => $transaction->total_amount,
                    'change_amount' => 0,
                    'status' => 'completed',
                    'confirmed_at' => now(),
                    'confirmed_by' => auth()->id()
                ]);
            }

            return redirect()->back()
                ->with('success', 'Pembayaran berhasil dikonfirmasi. Customer telah menerima notifikasi.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cancel customer order
     */
    public function cancelOrder(Request $request, $id)
    {
        try {
            $transaction = Transaction::with(['user', 'details.product'])->findOrFail($id);

            // Check if already processed
            if ($transaction->status !== 'pending') {
                return redirect()->back()
                    ->with('error', 'Pesanan sudah diproses sebelumnya');
            }

            // Return stock to products
            foreach ($transaction->details as $detail) {
                $product = Product::find($detail->product_id);
                if ($product) {
                    $product->increment('stock', $detail->quantity);
                }
            }

            // Update transaction status
            $transaction->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by' => auth()->id(),
                'cancellation_reason' => $request->reason ?? 'Dibatalkan oleh admin'
            ]);

            return redirect()->back()
                ->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan. Customer telah menerima notifikasi.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
