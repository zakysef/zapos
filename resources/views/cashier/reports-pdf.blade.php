<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #ec4899;
        }

        .header h1 {
            font-size: 24px;
            color: #ec4899;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 11px;
        }

        .info-section {
            margin-bottom: 20px;
            background: #f9fafb;
            padding: 15px;
            border-radius: 5px;
        }

        .info-section table {
            width: 100%;
        }

        .info-section td {
            padding: 5px 0;
        }

        .info-section td:first-child {
            font-weight: bold;
            width: 150px;
        }

        .metrics {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .metric-item {
            display: table-cell;
            width: 25%;
            padding: 15px;
            text-align: center;
            background: #f3f4f6;
            border-right: 2px solid #fff;
        }

        .metric-item:last-child {
            border-right: none;
        }

        .metric-label {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .metric-value {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
        }

        .table-container {
            margin-top: 20px;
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
            padding: 10px 8px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
        }

        table.data-table tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }

        table.data-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        table.data-table td {
            padding: 8px;
            font-size: 11px;
        }

        table.data-table tfoot {
            background: #f3f4f6;
            font-weight: bold;
        }

        table.data-table tfoot td {
            padding: 12px 8px;
            border-top: 2px solid #ec4899;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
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
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN PENJUALAN</h1>
        <p>ZA-POS System</p>
        <p>Periode: {{ $metrics['start_date'] }} - {{ $metrics['end_date'] }}</p>
    </div>

    <!-- Kasir Info -->
    <div class="info-section">
        <table>
            <tr>
                <td>Kasir</td>
                <td>: {{ auth()->user()->name }}</td>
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
            <div class="metric-label">Produk Terjual</div>
            <div class="metric-value">{{ number_format($metrics['total_products']) }}</div>
        </div>
        <div class="metric-item">
            <div class="metric-label">Rata-rata</div>
            <div class="metric-value">Rp {{ number_format($metrics['avg_transaction'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="table-container">
        <h3 style="margin-bottom: 10px; color: #374151;">Detail Transaksi</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Kode</th>
                    <th style="width: 20%;">Tanggal</th>
                    <th style="width: 25%;">Kasir</th>
                    <th style="width: 15%;">Metode</th>
                    <th style="width: 25%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->transaction_code }}</td>
                    <td>{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                    <td>{{ $transaction->user->name }}</td>
                    <td>
                        <span class="badge {{ $transaction->payment_method == 'cash' ? 'badge-cash' : 'badge-other' }}">
                            {{ strtoupper($transaction->payment_method) }}
                        </span>
                    </td>
                    <td class="text-right">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #9ca3af;">
                        Tidak ada transaksi pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($transactions->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right">TOTAL:</td>
                    <td class="text-right" style="color: #ec4899; font-size: 14px;">
                        Rp {{ number_format($metrics['total_sales'], 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis oleh sistem ZA-POS</p>
        <p>© {{ date('Y') }} ZA-POS. All rights reserved.</p>
    </div>
</body>

</html>