@extends('layouts.admin')

@section('title', 'Laporan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<!-- Filter & Export -->
<div class="bg-white rounded-xl shadow-lg mb-6 p-6">
    <form method="GET" id="reportFilterForm" class="space-y-4">
        <div class="flex flex-col md:flex-row justify-between items-end space-y-4 md:space-y-0 gap-4">
            <div class="flex-1 flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <div class="relative min-w-[180px]">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt mr-1 text-pink-500"></i>Tanggal Mulai
                    </label>
                    <input type="date" name="start_date" id="start_date" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent transition">
                </div>

                <div class="relative min-w-[180px]">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-check mr-1 text-pink-500"></i>Tanggal Akhir
                    </label>
                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date', now()->format('Y-m-d')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent transition">
                </div>

                <div class="min-w-[180px]">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-info-circle mr-1 text-pink-500"></i>Status
                    </label>
                    <select name="status" id="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 transition">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>✅ Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                    </select>
                </div>

                <!-- Quick Date Filters -->
                <div class="min-w-[180px]">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-bolt mr-1 text-pink-500"></i>Quick Filter
                    </label>
                    <select id="quickFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 transition">
                        <option value="">Custom</option>
                        <option value="today">Hari Ini</option>
                        <option value="yesterday">Kemarin</option>
                        <option value="this_week">Minggu Ini</option>
                        <option value="last_week">Minggu Lalu</option>
                        <option value="this_month">Bulan Ini</option>
                        <option value="last_month">Bulan Lalu</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="inline-flex items-center px-5 py-2.5 gradient-pink text-white rounded-lg text-sm font-semibold transition shadow-lg hover:opacity-90">
                    <i class="fas fa-filter mr-2"></i>
                    <span>Filter</span>
                </button>
                @if(request()->hasAny(['start_date','end_date','status']))
                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-5 py-2.5 bg-gray-500 hover:bg-gray-600 text-white rounded-lg text-sm font-semibold transition shadow-lg">
                    <i class="fas fa-times mr-2"></i>
                    <span>Reset</span>
                </a>
                @endif
            </div>
        </div>

        <!-- Export Buttons -->
        <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-gray-200">
            <label class="text-sm font-semibold text-gray-700">
                <i class="fas fa-download mr-1 text-pink-500"></i>Export Data:
            </label>
            <button type="button" onclick="exportPDF()" class="inline-flex items-center px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-bold transition shadow-lg hover:shadow-xl transform hover:scale-105">
                <i class="fas fa-file-pdf mr-2 text-lg"></i>
                <span>Download PDF</span>
            </button>
            <button type="button" onclick="exportExcel()" class="inline-flex items-center px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-bold transition shadow-lg hover:shadow-xl transform hover:scale-105">
                <i class="fas fa-file-excel mr-2 text-lg"></i>
                <span>Download Excel</span>
            </button>
            <span class="text-xs text-gray-500 italic">
                <i class="fas fa-info-circle mr-1"></i>Export akan menggunakan filter yang aktif
            </span>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-pink-100 text-sm font-medium">Penjualan Hari Ini</p>
                <h3 class="text-3xl font-bold mt-2">Rp {{ number_format($metrics['today_sales'], 0, ',', '.') }}</h3>
            </div>
            <i class="fas fa-money-bill-wave text-5xl text-pink-200 opacity-50"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Transaksi Hari Ini</p>
                <h3 class="text-3xl font-bold mt-2">{{ number_format($metrics['today_count']) }}</h3>
            </div>
            <i class="fas fa-receipt text-5xl text-blue-200 opacity-50"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-medium">Penjualan Bulan Ini</p>
                <h3 class="text-3xl font-bold mt-2">Rp {{ number_format($metrics['month_sales'], 0, ',', '.') }}</h3>
            </div>
            <i class="fas fa-chart-line text-5xl text-green-200 opacity-50"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium">Transaksi Bulan Ini</p>
                <h3 class="text-3xl font-bold mt-2">{{ number_format($metrics['month_count']) }}</h3>
            </div>
            <i class="fas fa-shopping-cart text-5xl text-purple-200 opacity-50"></i>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gradient-to-r from-pink-500 to-purple-500 text-white">
            <tr class="text-left text-sm font-semibold">
                <th class="px-6 py-4 uppercase">Kode</th>
                <th class="px-6 py-4 uppercase">Kasir/Customer</th>
                <th class="px-6 py-4 uppercase">Metode</th>
                <th class="px-6 py-4 uppercase">Total</th>
                <th class="px-6 py-4 uppercase">Status</th>
                <th class="px-6 py-4 uppercase">Tanggal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($transactions as $trx)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-mono font-semibold text-gray-800">{{ $trx->transaction_code }}</td>
                <td class="px-6 py-4">
                    <div class="font-medium text-gray-800">{{ $trx->user->name }}</div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $trx->user->role === 'admin' ? 'bg-purple-100 text-purple-700' : ($trx->user->role === 'cashier' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700') }}">
                        {{ ucfirst($trx->user->role) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase
                        {{ $trx->payment_method === 'cash' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $trx->payment_method === 'debit' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $trx->payment_method === 'credit' ? 'bg-purple-100 text-purple-700' : '' }}
                        {{ $trx->payment_method === 'qris' ? 'bg-orange-100 text-orange-700' : '' }}">
                        {{ $trx->payment_method }}
                    </span>
                </td>
                <td class="px-6 py-4 font-bold text-lg text-gray-800">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    @if($trx->status === 'pending')
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                        <i class="fas fa-clock mr-1"></i>Pending
                    </span>
                    @elseif($trx->status === 'completed')
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                        <i class="fas fa-check-circle mr-1"></i>Completed
                    </span>
                    @else
                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                        <i class="fas fa-times-circle mr-1"></i>Cancelled
                    </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    <div>{{ $trx->created_at->format('d M Y') }}</div>
                    <div class="text-xs text-gray-500">{{ $trx->created_at->format('H:i') }}</div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                    <i class="fas fa-inbox text-6xl mb-4 opacity-30"></i>
                    <p class="text-lg">Tidak ada data transaksi</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($transactions->hasPages())
<div class="mt-6 bg-white rounded-xl shadow-lg p-6">
    {{ $transactions->links() }}
</div>
@endif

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
            case 'last_week':
                const lastWeekEnd = new Date(today);
                lastWeekEnd.setDate(today.getDate() - today.getDay() - 1);
                const lastWeekStart = new Date(lastWeekEnd);
                lastWeekStart.setDate(lastWeekEnd.getDate() - 6);
                startDate = formatDate(lastWeekStart);
                endDate = formatDate(lastWeekEnd);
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

    function getFilterParams() {
        const params = new URLSearchParams();
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        const status = document.getElementById('status').value;

        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        if (status) params.append('status', status);

        return params.toString();
    }

    function exportPDF() {
        const params = getFilterParams();
        const url = `{{ route('admin.reports.export-pdf') }}${params ? '?' + params : ''}`;
        window.location.href = url;
    }

    function exportExcel() {
        const params = getFilterParams();
        const url = `{{ route('admin.reports.export-excel') }}${params ? '?' + params : ''}`;
        window.location.href = url;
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