<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransactionsExport;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Today's statistics - Include ALL transactions (cashier + customer orders)
        $todaySales = Transaction::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total_amount');

        $todayTransactions = Transaction::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        // Total products sold today (all completed transactions)
        $todayProducts = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->whereDate('transactions.created_at', $today)
            ->where('transactions.status', 'completed')
            ->sum('transaction_details.quantity');

        // Recent transactions (all transactions - both cashier and customer)
        $recentTransactions = Transaction::with('details.product', 'user')
            ->latest()
            ->take(10)
            ->get();

        // Top selling products (all time)
        $topProducts = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->where('transactions.status', 'completed')
            ->select('products.name', 'products.image', DB::raw('SUM(transaction_details.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name', 'products.image')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Pending orders count (customer orders yang belum dikonfirmasi)
        $pendingOrders = Transaction::where('status', 'pending')->count();

        return view('cashier.dashboard', compact(
            'todaySales',
            'todayTransactions',
            'todayProducts',
            'recentTransactions',
            'topProducts',
            'pendingOrders'
        ));
    }

    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // Get transactions for this cashier
        $transactions = Transaction::where('user_id', auth()->id())
            ->whereBetween('created_at', [$start, $end])
            ->with('user')
            ->latest()
            ->paginate(20);

        // Calculate metrics
        $metrics = [
            'total_sales' => Transaction::where('user_id', auth()->id())
                ->whereBetween('created_at', [$start, $end])
                ->where('status', 'completed')
                ->sum('total_amount'),

            'total_transactions' => Transaction::where('user_id', auth()->id())
                ->whereBetween('created_at', [$start, $end])
                ->count(),

            'total_products' => DB::table('transaction_details')
                ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                ->where('transactions.user_id', auth()->id())
                ->whereBetween('transactions.created_at', [$start, $end])
                ->sum('transaction_details.quantity'),

            'avg_transaction' => 0
        ];

        if ($metrics['total_transactions'] > 0) {
            $metrics['avg_transaction'] = $metrics['total_sales'] / $metrics['total_transactions'];
        }

        return view('cashier.reports', compact('transactions', 'metrics'));
    }

    public function downloadReport(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // Get transactions for this cashier
        $transactions = Transaction::where('user_id', auth()->id())
            ->whereBetween('created_at', [$start, $end])
            ->with('user')
            ->latest()
            ->get();

        // Calculate metrics
        $metrics = [
            'total_sales' => $transactions->sum('total_amount'),
            'total_transactions' => $transactions->count(),
            'total_products' => DB::table('transaction_details')
                ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                ->where('transactions.user_id', auth()->id())
                ->whereBetween('transactions.created_at', [$start, $end])
                ->sum('transaction_details.quantity'),
            'avg_transaction' => 0,
            'start_date' => Carbon::parse($startDate)->format('d M Y'),
            'end_date' => Carbon::parse($endDate)->format('d M Y'),
        ];

        if ($metrics['total_transactions'] > 0) {
            $metrics['avg_transaction'] = $metrics['total_sales'] / $metrics['total_transactions'];
        }

        $pdf = Pdf::loadView('cashier.reports-pdf', compact('transactions', 'metrics'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-penjualan-' . $startDate . '-to-' . $endDate . '.pdf');
    }

    public function downloadExcel(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        return Excel::download(
            new TransactionsExport($startDate, $endDate, auth()->id()),
            'laporan-kasir-' . $startDate . '-to-' . $endDate . '.xlsx'
        );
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

        return view('cashier.pending-orders', compact('pendingOrders'));
    }

    /**
     * Confirm customer payment
     */
    public function confirmPayment(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        // Validate payment amount for cash transactions
        if ($transaction->payment_method === 'cash') {
            $request->validate([
                'paid_amount' => 'required|numeric|min:' . $transaction->total_amount
            ]);

            $paidAmount = $request->paid_amount;
            $changeAmount = $paidAmount - $transaction->total_amount;

            $transaction->update([
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'status' => 'completed'
            ]);
        } else {
            // For non-cash payments, just mark as completed
            $transaction->update([
                'paid_amount' => $transaction->total_amount,
                'change_amount' => 0,
                'status' => 'completed'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Pembayaran berhasil dikonfirmasi');
    }

    /**
     * Cancel customer order
     */
    public function cancelOrder($id)
    {
        $transaction = Transaction::findOrFail($id);

        // Return stock to products
        foreach ($transaction->details as $detail) {
            $product = Product::find($detail->product_id);
            if ($product) {
                $product->increment('stock', $detail->quantity);
            }
        }

        $transaction->update(['status' => 'cancelled']);

        return redirect()->back()
            ->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan');
    }
}
