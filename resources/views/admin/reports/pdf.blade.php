<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            color: #333;
            padding: 15px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #ec4899;
        }

        .header h1 {
            font-size: 22px;
            color: #ec4899;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 10px;
        }

        .info-section {
            margin-bottom: 15px;
            background: #f9fafb;
            padding: 12px;
            border-radius: 3px;
        }

        .info-section table {
            width: 100%;
        }

        .info-section td {
            padding: 4px 0;
            font-size: 10px;
        }

        .info-section td:first-child {
            font-weight: bold;
            width: 120px;
        }

        .metrics {
            display: table;
            width: 100%;
            margin-bottom: 18px;
        }

        .metric-item {
            display: table-cell;
            width: 20%;
            padding: 12px;
            text-align: center;
            background: #f3f4f6;
            border-right: 2px solid #fff;
        }

        .metric-item:last-child {
            border-right: none;
        }

        .metric-label {
            font-size: 9px;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .metric-value {
            font-size: 14px;
            font-weight: bold;
            color: #1f2937;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data-table thead {
            background: #ec4899;
            color: white;
        }

        table.data-table th {
            padding: 8px 5px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
        }

        table.data-table tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }

        table.data-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        table.data-table td {
            padding: 6px 5px;
            font-size: 9px;
        }

        table.data-table tfoot {
            background: #f3f4f6;
            font-weight: bold;
        }

        table.data-table tfoot td {
            padding: 10px 5px;
            border-top: 2px solid #ec4899;
            font-size: 10px;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-cash {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-other {
            background: #dbeafe;
            color: #1e40af;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 9px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN PENJUALAN - ADMIN</h1>
        <p>ZA-POS System - Complete Sales Report</p>
        <p>Periode: {{ $metrics['start_date'] }} - {{ $metrics['end_date'] }}</p>
    </div>

    <!-- Info -->
    <div class="info-section">
        <table>
            <tr>
                <td>Dicetak Oleh</td>
                <td>: {{ auth()->user()->name }} (Admin)</td>
            </tr>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ now()->format('d M Y, H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <!-- Metrics -->
    <div class="metrics">
        <div class="metric-item">
            <div class="metric-label">Total Penjualan</div>
            <div class="metric-value">Rp {{ number_format($metrics['total_sales'], 0, ',', '.') }}</div>
        </div>
        <div class="metric-item">
            <div class="metric-label">Total Transaksi</div>
            <div class="metric-value">{{ number_format($metrics['total_transactions']) }}</div>
        </div>
        <div class="metric-item">
            <div class="metric-label">Total Diskon</div>
            <div class="metric-value">Rp {{ number_format($metrics['total_discount'], 0, ',', '.') }}</div>
        </div>
        <div class="metric-item">
            <div class="metric-label">Total Pajak</div>
            <div class="metric-value">Rp {{ number_format($metrics['total_tax'], 0, ',', '.') }}</div>
        </div>
        <div class="metric-item">
            <div class="metric-label">Rata-rata</div>
            <div class="metric-value">Rp {{ number_format($metrics['avg_transaction'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div>
        <h3 style="margin-bottom: 8px; color: #374151; font-size: 12px;">Detail Transaksi</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 12%;">Kode</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 15%;">Kasir</th>
                    <th style="width: 10%;">Metode</th>
                    <th style="width: 12%;" class="text-right">Subtotal</th>
                    <th style="width: 10%;" class="text-right">Diskon</th>
                    <th style="width: 10%;" class="text-right">Pajak</th>
                    <th style="width: 16%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->transaction_code }}</td>
                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $transaction->user->name }}</td>
                    <td>
                        <span class="badge {{ $transaction->payment_method == 'cash' ? 'badge-cash' : 'badge-other' }}">
                            {{ strtoupper($transaction->payment_method) }}
                        </span>
                    </td>
                    <td class="text-right">{{ number_format($transaction->subtotal ?? $transaction->total_amount, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($transaction->discount_amount ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($transaction->tax_amount ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>{{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px; color: #9ca3af;">
                        Tidak ada transaksi pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($transactions->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="7" class="text-right">GRAND TOTAL:</td>
                    <td class="text-right" style="color: #ec4899; font-size: 12px;">
                        <strong>Rp {{ number_format($metrics['total_sales'], 0, ',', '.') }}</strong>
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis oleh sistem ZA-POS</p>
        <p>© {{ date('Y') }} ZA-POS. All rights reserved. | Confidential Document</p>
    </div>
</body>

</html>