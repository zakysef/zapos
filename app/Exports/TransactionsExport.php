<?php

namespace App\Exports;

use App\Models\Transaction;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $startDate;
    protected $endDate;
    protected $userId;
    protected $status;
    protected $paymentMethod;

    public function __construct($startDate, $endDate, $userId = null, $status = null, $paymentMethod = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->userId = $userId;
        $this->status = $status;
        $this->paymentMethod = $paymentMethod;
    }

    public function collection()
    {
        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();

        $query = Transaction::with('user')
            ->whereBetween('created_at', [$start, $end]);

        // Filter by user if provided (for cashier reports)
        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }

        // Filter by status if provided
        if ($this->status) {
            $query->where('status', $this->status);
        }

        // Filter by payment method if provided
        if ($this->paymentMethod) {
            $query->where('payment_method', $this->paymentMethod);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Transaksi',
            'Tanggal',
            'Kasir',
            'Metode Pembayaran',
            'Subtotal',
            'Diskon',
            'Pajak',
            'Total',
            'Dibayar',
            'Kembalian',
            'Status'
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->transaction_code,
            $transaction->created_at->format('d/m/Y H:i:s'),
            $transaction->user->name,
            strtoupper($transaction->payment_method),
            $transaction->subtotal ?? $transaction->total_amount,
            $transaction->discount_amount ?? 0,
            $transaction->tax_amount ?? 0,
            $transaction->total_amount,
            $transaction->paid_amount,
            $transaction->change_amount,
            ucfirst($transaction->status)
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold header
            1 => ['font' => ['bold' => true, 'size' => 12], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'EC4899']]],
        ];
    }

    public function title(): string
    {
        return 'Laporan Penjualan';
    }
}
