@extends('layouts.pos')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="min-h-screen pb-8">
    <div class="space-y-6">
        <!-- Header Navigation with Quick Access -->
        <div class="gradient-pink rounded-2xl p-6 text-white shadow-2xl">
            <!-- Welcome & Logout -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex-1">
                    <h1 class="text-3xl font-bold mb-2" style="font-family: 'Poppins', sans-serif;">
                        <i class="fas fa-cash-register mr-2 text-pink-700"></i>
                        Selamat Datang, {{ auth()->user()->name }}!
                    </h1>
                    <p class="text-pink-700" style="font-family: 'Poppins', sans-serif; font-weight: 500;">
                        Siap melayani pelanggan hari ini
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl font-bold transition shadow-lg transform hover:scale-105">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Quick Navigation Buttons -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- POS Button -->
                <a href="{{ url('/cashier/pos') }}" class="group bg-white hover:bg-pink-50 rounded-xl p-5 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl border-2 border-white">
                    <div class="flex items-center space-x-4">
                        <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl p-4 group-hover:scale-110 transition-transform shadow-md">
                            <i class="fas fa-cash-register text-3xl text-white"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-xl text-gray-800 group-hover:text-pink-600 transition-colors" style="font-family: 'Poppins', sans-serif;">POS</h3>
                            <p class="text-sm text-gray-600 group-hover:text-pink-500" style="font-family: 'Poppins', sans-serif;">Buat Transaksi Baru</p>
                        </div>
                        <i class="fas fa-arrow-right text-2xl text-pink-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </div>
                </a>

                <!-- Riwayat Transaksi Button -->
                <a href="{{ url('/cashier/transactions') }}" class="group bg-white hover:bg-purple-50 rounded-xl p-5 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl border-2 border-white">
                    <div class="flex items-center space-x-4">
                        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-4 group-hover:scale-110 transition-transform shadow-md">
                            <i class="fas fa-history text-3xl text-white"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-xl text-gray-800 group-hover:text-purple-600 transition-colors" style="font-family: 'Poppins', sans-serif;">Riwayat Transaksi</h3>
                            <p class="text-sm text-gray-600 group-hover:text-purple-500" style="font-family: 'Poppins', sans-serif;">Lihat Semua Transaksi</p>
                        </div>
                        <i class="fas fa-arrow-right text-2xl text-purple-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </div>
                </a>

                <!-- Laporan Button -->
                <a href="{{ url('/cashier/reports') }}" class="group bg-white hover:bg-blue-50 rounded-xl p-5 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl border-2 border-white">
                    <div class="flex items-center space-x-4">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-4 group-hover:scale-110 transition-transform shadow-md">
                            <i class="fas fa-chart-bar text-3xl text-white"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-xl text-gray-800 group-hover:text-blue-600 transition-colors" style="font-family: 'Poppins', sans-serif;">Laporan</h3>
                            <p class="text-sm text-gray-600 group-hover:text-blue-500" style="font-family: 'Poppins', sans-serif;">Laporan Penjualan</p>
                        </div>
                        <i class="fas fa-arrow-right text-2xl text-blue-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </div>
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Today's Sales -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-pink-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Penjualan Hari Ini</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">Rp {{ number_format($todaySales, 0, ',', '.') }}</h3>
                        <p class="text-pink-600 text-xs mt-2">
                            <i class="fas fa-chart-line mr-1"></i> {{ $todayTransactions }} Transaksi
                        </p>
                    </div>
                    <div class="bg-pink-100 rounded-full p-4">
                        <i class="fas fa-money-bill-wave text-3xl text-pink-600"></i>
                    </div>
                </div>
            </div>

            <!-- Products Sold -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Produk Terjual</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($todayProducts) }}</h3>
                        <p class="text-purple-600 text-xs mt-2">
                            <i class="fas fa-box mr-1"></i> Item Hari Ini
                        </p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-4">
                        <i class="fas fa-shopping-bag text-3xl text-purple-600"></i>
                    </div>
                </div>
            </div>

            <!-- Transaction Count -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Transaksi</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($todayTransactions) }}</h3>
                        <p class="text-blue-600 text-xs mt-2">
                            <i class="fas fa-receipt mr-1"></i> Hari Ini
                        </p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-4">
                        <i class="fas fa-cash-register text-3xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <!-- Order Customer (Customer Online Orders) -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Order Customer</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($pendingOrders) }}</h3>
                        <p class="text-orange-600 text-xs mt-2">
                            <i class="fas fa-shopping-bag mr-1"></i> Perlu Diproses
                        </p>
                    </div>
                    <div class="bg-orange-100 rounded-full p-4">
                        <i class="fas fa-shopping-cart text-3xl text-orange-600"></i>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-gray-200">
                    @if($pendingOrders > 0)
                    <a href="{{ route('cashier.pending-orders') }}" class="text-xs text-orange-600 hover:text-orange-700 font-semibold flex items-center justify-between">
                        <span><i class="fas fa-arrow-right mr-1"></i> Proses Sekarang</span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    @else
                    <p class="text-xs text-gray-500">
                        <i class="fas fa-check-circle mr-1"></i>
                        Tidak ada order pending
                    </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Transactions -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800">
                        <i class="fas fa-history mr-2 text-pink-500"></i>
                        Transaksi Terbaru
                    </h3>
                    <a href="{{ route('cashier.transactions') }}" class="text-pink-600 hover:text-pink-700 text-sm font-semibold">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($recentTransactions as $transaction)
                    <div class="transaction-card flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-pink-50 transition cursor-pointer group" data-transaction-id="{{ $transaction->id }}">
                        <div class="flex-1">
                            <p class="font-mono text-sm font-bold text-pink-600 group-hover:text-pink-700">{{ $transaction->transaction_code }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $transaction->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <div class="text-right mr-3">
                            <p class="text-lg font-bold text-gray-800">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</p>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                            {{ $transaction->payment_method == 'cash' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ strtoupper($transaction->payment_method) }}
                            </span>
                        </div>
                        <div class="text-pink-500 group-hover:text-pink-700">
                            <i class="fas fa-eye text-lg"></i>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <i class="fas fa-receipt text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Belum ada transaksi hari ini</p>
                        <a href="{{ route('cashier.pos.index') }}" class="inline-block mt-4 px-6 py-2 bg-pink-500 text-white rounded-lg font-semibold hover:bg-pink-600 transition">
                            Mulai Transaksi
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Top Products -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-6">
                    <i class="fas fa-star mr-2 text-yellow-500"></i>
                    Produk Terlaris
                </h3>
                <div class="space-y-3">
                    @forelse($topProducts as $product)
                    <div class="flex items-center justify-between p-3 bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 to-purple-500 flex items-center justify-center text-white font-bold">
                                {{ $loop->iteration }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $product->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-pink-600">{{ $product->total_sold }}</p>
                            <p class="text-xs text-gray-500">Terjual</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-box-open text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500 text-sm">Belum ada data</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Transaksi -->
<div id="transactionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="gradient-pink p-6 text-white rounded-t-2xl sticky top-0 z-10">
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
<script type="application/json" id="transaction-data">
    @json($recentTransactions)
</script>
<script>
    // Transaction Modal Functions
    const transactionDataElement = document.getElementById('transaction-data');
    const transactionData = transactionDataElement ? JSON.parse(transactionDataElement.textContent) : [];

    // Event delegation for transaction cards
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.transaction-card').forEach(card => {
            card.addEventListener('click', function() {
                const transactionId = this.dataset.transactionId;
                showTransactionDetail(transactionId);
            });
        });
    });

    function showTransactionDetail(transactionId) {
        const transaction = transactionData.find(t => t.id == transactionId);
        if (!transaction) {
            alert('Data transaksi tidak ditemukan');
            return;
        }

        const modalContent = generateTransactionDetailHTML(transaction);
        document.getElementById('modalContent').innerHTML = modalContent;
        document.getElementById('transactionModal').classList.remove('hidden');
    }

    function generateTransactionDetailHTML(transaction) {
        const discountSection = transaction.discount_amount > 0 ? `
            <div class="flex items-center justify-between mb-2 text-yellow-200">
                <span class="text-sm"><i class="fas fa-tag mr-1"></i>Diskon</span>
                <span class="font-semibold">- Rp ${formatNumber(transaction.discount_amount)}</span>
            </div>
        ` : '';

        const cashSection = transaction.payment_method === 'cash' && transaction.cash_amount ? `
            <div class="mt-3 pt-3 border-t border-white border-opacity-30">
                <div class="flex items-center justify-between text-sm mb-1">
                    <span>Tunai</span>
                    <span>Rp ${formatNumber(transaction.cash_amount)}</span>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span>Kembalian</span>
                    <span class="font-semibold">Rp ${formatNumber(transaction.change_amount)}</span>
                </div>
            </div>
        ` : '';

        const productRows = transaction.details.map(detail => `
            <tr>
                <td class="px-4 py-3 text-sm text-gray-800">${detail.product.name}</td>
                <td class="px-4 py-3 text-sm text-center font-semibold">${detail.quantity}</td>
                <td class="px-4 py-3 text-sm text-right">Rp ${formatNumber(detail.price)}</td>
                <td class="px-4 py-3 text-sm text-right font-semibold">Rp ${formatNumber(detail.subtotal)}</td>
            </tr>
        `).join('');

        return `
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
                            <p class="font-semibold text-gray-800">${formatDate(transaction.created_at)}</p>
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
                                ${productRows}
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="bg-gradient-to-r from-pink-500 to-purple-500 p-4 rounded-lg text-white">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm">Subtotal</span>
                        <span class="font-semibold">Rp ${formatNumber(transaction.total_amount)}</span>
                    </div>
                    ${discountSection}
                    <div class="border-t border-white border-opacity-30 pt-2 mt-2">
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold">TOTAL</span>
                            <span class="text-2xl font-bold">Rp ${formatNumber(transaction.total_amount)}</span>
                        </div>
                    </div>
                    ${cashSection}
                </div>

                <!-- Close Button -->
                <div class="flex justify-end pt-4">
                    <button onclick="closeModal()" class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition">
                        <i class="fas fa-times mr-2"></i>Tutup
                    </button>
                </div>
            </div>
        `;
    }

    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    function formatDate(dateString) {
        return new Date(dateString).toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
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