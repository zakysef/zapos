@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')
@section('page-description', 'Ringkasan aktivitas bisnis hari ini')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Penjualan Hari Ini -->
        <div class="stat-card p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-pink-100 text-sm font-medium">Penjualan Hari Ini</p>
                    <h3 class="text-3xl font-bold mt-2">Rp {{ number_format($todaySales, 0, ',', '.') }}</h3>
                    <p class="text-pink-100 text-xs mt-2">
                        <i class="fas fa-chart-line mr-1"></i> {{ $todayTransactions }} Transaksi
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-4">
                    <i class="fas fa-money-bill-wave text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Produk Terjual -->
        <div class="bg-white rounded-xl p-6 shadow-lg border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Produk Terjual</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($todayProducts) }}</h3>
                    <p class="text-gray-500 text-xs mt-2">
                        <i class="fas fa-box mr-1"></i> Hari Ini
                    </p>
                </div>
                <div class="bg-purple-100 rounded-full p-4">
                    <i class="fas fa-shopping-cart text-3xl text-purple-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Produk -->
        <div class="bg-white rounded-xl p-6 shadow-lg border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Produk</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($totalProducts) }}</h3>
                    <p class="text-red-500 text-xs mt-2">
                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ $lowStockProducts }} Stok Menipis
                    </p>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-box-open text-3xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- Total User -->
        <div class="bg-white rounded-xl p-6 shadow-lg border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Kasir</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($totalCashiers) }}</h3>
                    <p class="text-green-600 text-xs mt-2">
                        <i class="fas fa-user-check mr-1"></i> Active Users
                    </p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <i class="fas fa-users text-3xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sales Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800">
                    <i class="fas fa-chart-line mr-2 text-pink-500"></i>Grafik Penjualan
                </h3>
                <form method="GET" action="{{ route('admin.dashboard') }}" id="chartFilterForm">
                    <select name="chart_filter" id="chartFilter" class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-pink-500 transition" onchange="this.form.submit()">
                        <option value="this_month" {{ request('chart_filter', 'this_month') == 'this_month' ? 'selected' : '' }}>
                            <i class="fas fa-calendar-day"></i> Bulan Ini (30 Hari)
                        </option>
                        <option value="last_month" {{ request('chart_filter') == 'last_month' ? 'selected' : '' }}>
                            <i class="fas fa-calendar-minus"></i> Bulan Lalu
                        </option>
                        <option value="last_3_months" {{ request('chart_filter') == 'last_3_months' ? 'selected' : '' }}>
                            <i class="fas fa-calendar-alt"></i> 3 Bulan Terakhir (90 Hari)
                        </option>
                    </select>
                </form>
            </div>
            <div class="relative">
                <canvas id="salesChart" height="80"></canvas>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Produk Terlaris</h3>
            <div class="space-y-4">
                @forelse($topProducts as $product)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-pink-50 transition">
                    <div class="flex items-center space-x-3">
                        <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-pink-500 to-purple-500 flex items-center justify-center text-white font-bold">
                            {{ $loop->iteration }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary">{{ $product->total_sold }}</p>
                        <p class="text-xs text-gray-500">Terjual</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-gray-500 py-8">Belum ada data penjualan</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Transaksi Terbaru</h3>
            <a href="{{ route('admin.reports.index') }}" class="text-primary hover:underline text-sm font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kode Transaksi</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kasir</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Pembayaran</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recentTransactions as $transaction)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-gray-800">{{ $transaction->transaction_code }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-600">{{ $transaction->user->name }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-gray-800">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $transaction->payment_method == 'cash' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst($transaction->payment_method) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $transaction->created_at->format('H:i, d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <button onclick="showTransactionDetail('{{ $transaction->id }}')" class="text-pink-500 hover:text-pink-700 transition" title="Lihat Detail">
                                <i class="fas fa-eye text-lg"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            Belum ada transaksi hari ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Transaksi -->
<div id="transactionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="gradient-pink p-6 text-white rounded-t-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold">
                    <i class="fas fa-receipt mr-2"></i>Detail Transaksi
                </h3>
                <button onclick="closeModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
        </div>

        <div id="modalContent" class="p-6">
            <div class="flex items-center justify-center py-12">
                <i class="fas fa-spinner fa-spin text-4xl text-pink-500"></i>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="application/json" id="sales-data">
    @json($salesChart)
</script>
<script type="application/json" id="transaction-data">
    @json($recentTransactions)
</script>
<script>
    // Sales Chart
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart');
        if (!ctx) return;

        const salesDataElement = document.getElementById('sales-data');
        const salesData = salesDataElement ? JSON.parse(salesDataElement.textContent) : [];

        if (salesData.length === 0) {
            console.warn('No sales data available');
            return;
        }

        new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: salesData.map(item => item.label),
                datasets: [{
                    label: 'Penjualan',
                    data: salesData.map(item => item.total),
                    borderColor: '#D63484',
                    backgroundColor: 'rgba(214, 52, 132, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#D63484',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1a1a1a',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#FF9BD2',
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value / 1000) + 'k';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });

    // Transaction Modal Functions
    const transactionDataElement = document.getElementById('transaction-data');
    const transactionData = transactionDataElement ? JSON.parse(transactionDataElement.textContent) : [];

    function showTransactionDetail(transactionId) {
        const transaction = transactionData.find(t => t.id == transactionId);
        if (!transaction) {
            alert('Data transaksi tidak ditemukan');
            return;
        }

        const modalContent = `
            <div class="space-y-4">
                <!-- Header Info -->
                <div class="bg-gradient-to-r from-pink-50 to-purple-50 p-4 rounded-lg border-2 border-pink-200">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Kode Transaksi</p>
                            <p class="font-mono font-bold text-lg text-gray-800">${transaction.transaction_code}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Tanggal & Waktu</p>
                            <p class="font-semibold text-gray-800">${new Date(transaction.created_at).toLocaleString('id-ID')}</p>
                        </div>
                    </div>
                </div>

                <!-- Kasir Info -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-xs text-gray-600 mb-1"><i class="fas fa-user mr-1"></i>Kasir</p>
                        <p class="font-semibold text-gray-800">${transaction.user.name}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-xs text-gray-600 mb-1"><i class="fas fa-credit-card mr-1"></i>Metode Pembayaran</p>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase ${transaction.payment_method === 'cash' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700'}">
                            ${transaction.payment_method}
                        </span>
                    </div>
                </div>

                <!-- Products Table -->
                <div>
                    <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-shopping-cart mr-2 text-pink-500"></i>Detail Produk
                    </h4>
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Produk</th>
                                    <th class="px-4 py-2 text-center text-xs font-semibold text-gray-600">Qty</th>
                                    <th class="px-4 py-2 text-right text-xs font-semibold text-gray-600">Harga</th>
                                    <th class="px-4 py-2 text-right text-xs font-semibold text-gray-600">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                ${transaction.details.map(detail => `
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-800">${detail.product.name}</td>
                                        <td class="px-4 py-3 text-sm text-center font-semibold">${detail.quantity}</td>
                                        <td class="px-4 py-3 text-sm text-right">Rp ${new Intl.NumberFormat('id-ID').format(detail.price)}</td>
                                        <td class="px-4 py-3 text-sm text-right font-semibold">Rp ${new Intl.NumberFormat('id-ID').format(detail.subtotal)}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="bg-gradient-to-r from-pink-500 to-purple-500 p-4 rounded-lg text-white">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm">Subtotal</span>
                        <span class="font-semibold">Rp ${new Intl.NumberFormat('id-ID').format(transaction.total_amount)}</span>
                    </div>
                    ${transaction.discount_amount > 0 ? `
                        <div class="flex items-center justify-between mb-2 text-yellow-200">
                            <span class="text-sm"><i class="fas fa-tag mr-1"></i>Diskon</span>
                            <span class="font-semibold">- Rp ${new Intl.NumberFormat('id-ID').format(transaction.discount_amount)}</span>
                        </div>
                    ` : ''}
                    <div class="border-t border-white border-opacity-30 pt-2 mt-2">
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold">TOTAL</span>
                            <span class="text-2xl font-bold">Rp ${new Intl.NumberFormat('id-ID').format(transaction.total_amount)}</span>
                        </div>
                    </div>
                    ${transaction.payment_method === 'cash' && transaction.cash_amount ? `
                        <div class="mt-3 pt-3 border-t border-white border-opacity-30">
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span>Tunai</span>
                                <span>Rp ${new Intl.NumberFormat('id-ID').format(transaction.cash_amount)}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span>Kembalian</span>
                                <span class="font-semibold">Rp ${new Intl.NumberFormat('id-ID').format(transaction.change_amount)}</span>
                            </div>
                        </div>
                    ` : ''}
                </div>

                <!-- Close Button -->
                <div class="flex justify-end pt-4">
                    <button onclick="closeModal()" class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition">
                        <i class="fas fa-times mr-2"></i>Tutup
                    </button>
                </div>
            </div>
        `;

        document.getElementById('modalContent').innerHTML = modalContent;
        document.getElementById('transactionModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('transactionModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('transactionModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
</script>
@endpush
@endsection