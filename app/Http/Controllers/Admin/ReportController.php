<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransactionsExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $monthly = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);

        $metrics = [
            'today_sales' => Transaction::whereDate('created_at', $today)->where('status', 'completed')->sum('total_amount'),
            'today_count' => Transaction::whereDate('created_at', $today)->count(),
            'month_sales' => (clone $monthly)->where('status', 'completed')->sum('total_amount'),
            'month_count' => (clone $monthly)->count(),
        ];

        // Apply filter if dates provided
        $query = Transaction::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        // Filter by status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $transactions = $query->paginate(20);

        return view('admin.reports.index', compact('metrics', 'transactions'));
    }

    public function sales(Request $request)
    {
        $query = Transaction::with('user')->orderBy('created_at', 'desc');

        // Filter by date range
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->input('to'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        $transactions = $query->paginate(50)->appends($request->all());

        // Calculate summary
        $summary = [
            'total' => $query->sum('total_amount'),
            'count' => $query->count(),
            'avg' => $query->count() > 0 ? $query->sum('total_amount') / $query->count() : 0,
        ];

        return view('admin.reports.sales', compact('transactions', 'summary'));
    }

    public function exportPDF(Request $request)
    {
        // Use filter dates from request or default to today
        $startDate = $request->input('start_date') ?? $request->input('from', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date') ?? $request->input('to', Carbon::today()->format('Y-m-d'));
        $status = $request->input('status');
        $paymentMethod = $request->input('payment_method');

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $query = Transaction::with('user', 'details.product')
            ->whereBetween('created_at', [$start, $end]);

        // Apply filters
        if ($status) {
            $query->where('status', $status);
        }
        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        $metrics = [
            'total_sales' => $transactions->sum('total_amount'),
            'total_transactions' => $transactions->count(),
            'total_discount' => $transactions->sum('discount_amount'),
            'total_tax' => $transactions->sum('tax_amount'),
            'avg_transaction' => $transactions->count() > 0 ? $transactions->sum('total_amount') / $transactions->count() : 0,
            'start_date' => Carbon::parse($startDate)->format('d M Y'),
            'end_date' => Carbon::parse($endDate)->format('d M Y'),
        ];

        $pdf = Pdf::loadView('admin.reports.pdf', compact('transactions', 'metrics'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-penjualan-' . $startDate . '-to-' . $endDate . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        // Use filter dates from request or default to today
        $startDate = $request->input('start_date') ?? $request->input('from', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date') ?? $request->input('to', Carbon::today()->format('Y-m-d'));
        $status = $request->input('status');
        $paymentMethod = $request->input('payment_method');

        return Excel::download(
            new TransactionsExport($startDate, $endDate, null, $status, $paymentMethod),
            'laporan-penjualan-' . $startDate . '-to-' . $endDate . '.xlsx'
        );
    }
}
