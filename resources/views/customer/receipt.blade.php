<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - {{ $transaction->transaction_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            padding: 20px;
            max-width: 400px;
            margin: 0 auto;
        }

        .receipt {
            border: 2px dashed #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .store-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .store-info {
            font-size: 12px;
            color: #666;
        }

        .section {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #ccc;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .label {
            font-weight: bold;
        }

        table {
            width: 100%;
            font-size: 13px;
            margin: 10px 0;
        }

        th {
            text-align: left;
            border-bottom: 1px solid #333;
            padding-bottom: 5px;
        }

        td {
            padding: 5px 0;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #333;
        }

        .grand-total {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }

        .print-button {
            text-align: center;
            margin: 20px 0;
        }

        .btn-print {
            background: #E53888;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-print:hover {
            background: #AC1754;
        }

        @media print {
            .print-button {
                display: none;
            }

            .receipt {
                border: none;
            }
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }

        .status-paid {
            background: #dcfce7;
            color: #166534;
        }

        .status-pending {
            background: #fef3c7;
            color: #854d0e;
        }
    </style>
</head>

<body>
    <div class="print-button">
        <button class="btn-print" onclick="window.print()">
            <i class="bi bi-printer-fill"></i> Cetak Struk
        </button>
    </div>

    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <div class="store-name">{{ $setting->store_name ?? 'ZA-POS' }}</div>
            <div class="store-info">
                {{ $setting->address ?? 'Alamat Toko' }}<br>
                Telp: {{ $setting->phone ?? '(021) 1234-5678' }}<br>
                Email: {{ $setting->email ?? 'info@zapos.com' }}
            </div>
        </div>

        <!-- Transaction Info -->
        <div class="section">
            <div class="row">
                <span class="label">No. Transaksi:</span>
                <span>{{ $transaction->transaction_code }}</span>
            </div>
            <div class="row">
                <span class="label">Tanggal:</span>
                <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="row">
                <span class="label">Kasir:</span>
                <span>{{ $transaction->user->name }}</span>
            </div>
            <div class="row">
                <span class="label">Pembayaran:</span>
                <span style="text-transform: uppercase;">{{ $transaction->payment_method }}</span>
            </div>
            <div class="text-center">
                @if($transaction->status === 'paid')
                <span class="status-badge status-paid">✓ LUNAS</span>
                @else
                <span class="status-badge status-pending">⏱ MENUNGGU PEMBAYARAN</span>
                @endif
            </div>
        </div>

        <!-- Items -->
        <div class="section">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->details as $detail)
                    <tr>
                        <td>{{ $detail->product->name }}</td>
                        <td class="text-center">{{ $detail->quantity }}</td>
                        <td class="text-right">{{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="total-section">
            <div class="row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>

            @if($transaction->discount_amount > 0)
            <div class="row" style="color: #16a34a;">
                <span>Diskon:</span>
                <span>- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif

            @if($transaction->tax_amount > 0)
            <div class="row">
                <span>Pajak (PPN 11%):</span>
                <span>Rp {{ number_format($transaction->tax_amount, 0, ',', '.') }}</span>
            </div>
            @endif

            <div class="row grand-total">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>

            @if($transaction->payment_method === 'cash')
            <div class="row" style="margin-top: 10px;">
                <span>Dibayar:</span>
                <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="row">
                <span>Kembalian:</span>
                <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>{{ $setting->receipt_footer ?? 'Terima kasih atas kunjungan Anda!' }}</p>
            <p style="margin-top: 10px;">{{ $setting->website ?? 'www.zapos.com' }}</p>
            <p style="margin-top: 15px; font-size: 10px;">Struk ini adalah bukti pembayaran yang sah</p>
        </div>
    </div>

    <script>
        // Auto print on load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>

</html>