@extends('layouts.pos')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-file-alt text-pink-500 mr-2"></i>
                    Laporan Penjualan
                </h1>
                <p class="text-gray-600">Periode: {{ request('start_date', now()->format('d M Y')) }} - {{ request('end_date', now()->format('d M Y')) }}</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('cashier.dashboard') }}" class="px-4 py-2 bg-pink-100 hover:bg-pink-200 text-pink-600 rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button onclick="window.print()" class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-print mr-2"></i>Cetak
                </button>
                <a href="{{ route('cashier.reports.download', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-file-pdf mr-2"></i>PDF
                </a>
                <a href="{{ route('cashier.reports.excel', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-file-excel mr-2"></i>Excel
                </a>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-lg p-6 print:hidden">
        <form method="GET" id="reportFilterForm" class="space-y-4">
            <div class="flex flex-col md:flex-row items-end gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt mr-1 text-pink-500"></i>Tanggal Mulai
                    </label>
                    <input type="date" name="start_date" id="start_date" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 transition">
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-check mr-1 text-pink-500"></i>Tanggal Akhir
                    </label>
                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date', now()->format('Y-m-d')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 transition">
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-bolt mr-1 text-pink-500"></i>Quick Filter
                    </label>
                    <select id="quickFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 transition">
                        <option value="">Custom</option>
                        <option value="today">Hari Ini</option>
                        <option value="yesterday">Kemarin</option>
                        <option value="this_week">Minggu Ini</option>
                        <option value="this_month">Bulan Ini</option>
                        <option value="last_month">Bulan Lalu</option>
                    </select>
                </div>
                <button type="submit" class="px-6 py-2.5 gradient-pink text-white rounded-lg font-semibold transition shadow-lg hover:opacity-90">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                @if(request()->hasAny(['start_date', 'end_date']))
                <a href="{{ route('cashier.reports') }}" class="px-6 py-2.5 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition shadow-lg">
                    <i class="fas fa-times mr-2"></i>Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-pink-500">
            <p class="text-sm text-gray-600 mb-1">Total Penjualan</p>
            <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($metrics['total_sales'], 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
            <p class="text-sm text-gray-600 mb-1">Total Transaksi</p>
            <h3 class="text-2xl font-bold text-gray-800">{{ number_format($metrics['total_transactions']) }}</h3>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
            <p class="text-sm text-gray-600 mb-1">Produk Terjual</p>
            <h3 class="text-2xl font-bold text-gray-800">{{ number_format($metrics['total_products']) }}</h3>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
            <p class="text-sm text-gray-600 mb-1">Rata-rata Transaksi</p>
            <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($metrics['avg_transaction'], 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-800">Detail Transaksi</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kasir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-pink-600">{{ $transaction->transaction_code }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $transaction->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                            {{ $transaction->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $transaction->payment_method == 'cash' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ strtoupper($transaction->payment_method) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-gray-800">
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-3 block"></i>
                            Tidak ada transaksi pada periode ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($transactions->count() > 0)
                <tfoot class="bg-gray-50 font-bold">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-right text-sm text-gray-700">
                            TOTAL:
                        </td>
                        <td class="px-6 py-4 text-right text-lg text-pink-600">
                            Rp {{ number_format($metrics['total_sales'], 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="print:hidden">
        {{ $transactions->appends(request()->query())->links() }}
    </div>
</div>

@push('styles')
<style>
    @media print {
        .print\\:hidden {
            display: none !important;
        }

        body {
            font-size: 12px;
        }

        .gradient-pink {
            background: #ec4899 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Quick Filter Date Selection
    document.getElementById('quickFilter').addEventListener('change', function() {
        const filter = this.value;
        const today = new Date();
        let startDate, endDate;

        switch (filter) {
            case 'today':
                startDate = endDate = formatDate(today);
                break;
            case 'yesterday':
                const yesterday = new Date(today);
                yesterday.setDate(yesterday.getDate() - 1);
                startDate = endDate = formatDate(yesterday);
                break;
            case 'this_week':
                const firstDay = new Date(today);
                firstDay.setDate(today.getDate() - today.getDay());
                startDate = formatDate(firstDay);
                endDate = formatDate(today);
                break;
            case 'this_month':
                startDate = formatDate(new Date(today.getFullYear(), today.getMonth(), 1));
                endDate = formatDate(today);
                break;
            case 'last_month':
                const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                const lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
                startDate = formatDate(lastMonth);
                endDate = formatDate(lastMonthEnd);
                break;
            default:
                return;
        }

        document.getElementById('start_date').value = startDate;
        document.getElementById('end_date').value = endDate;

        // Auto submit form
        document.getElementById('reportFilterForm').submit();
    });

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // Validate date range
    document.getElementById('reportFilterForm').addEventListener('submit', function(e) {
        const startDate = new Date(document.getElementById('start_date').value);
        const endDate = new Date(document.getElementById('end_date').value);

        if (startDate > endDate) {
            e.preventDefault();
            alert('⚠️ Tanggal mulai tidak boleh lebih besar dari tanggal akhir!');
            return false;
        }
    });
</script>
@endpush
@endsection