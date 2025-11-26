@extends('layouts.admin')

@section('title', 'Konfirmasi Pembayaran Customer')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div
                    class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl shadow-lg flex items-center justify-center relative">
                    <i class="bi bi-bell-fill text-white text-3xl"></i>
                    <span class="absolute -top-1 -right-1 flex h-5 w-5">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span
                            class="relative inline-flex rounded-full h-5 w-5 bg-red-500 text-white text-xs items-center justify-center font-bold">{{
                            $pendingOrders->total() }}</span>
                    </span>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Konfirmasi Pembayaran Customer</h1>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="bi bi-info-circle-fill mr-1"></i>
                        Kelola dan konfirmasi pembayaran dari pesanan customer
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.dashboard') }}"
                class="group flex items-center gap-2 px-5 py-3 bg-gray-700 hover:bg-gray-800 text-white rounded-xl transition-all duration-200 shadow-md hover:shadow-lg"
                title="Kembali ke Dashboard">
                <i class="bi bi-arrow-left"></i>
                <span class="font-semibold">Kembali</span>
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm animate-fade-in">
        <div class="flex items-center">
            <i class="bi bi-check-circle-fill text-green-500 text-2xl mr-3"></i>
            <div>
                <p class="text-green-800 font-semibold">{{ session('success') }}</p>
            </div>
            <button onclick="this.parentElement.parentElement.remove()"
                class="ml-auto text-green-500 hover:text-green-700">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-fade-in">
        <div class="flex items-center">
            <i class="bi bi-exclamation-circle-fill text-red-500 text-2xl mr-3"></i>
            <div>
                <p class="text-red-800 font-semibold">{{ session('error') }}</p>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-700">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>
    @endif

    <!-- Pending Orders Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 via-red-500 to-pink-500 px-6 py-5">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-white flex items-center gap-3">
                    <i class="bi bi-clock-history"></i>
                    Pesanan Menunggu Konfirmasi
                </h2>
                <div class="bg-white/20 backdrop-blur-sm px-5 py-2.5 rounded-full border border-white/30">
                    <span class="text-white font-bold text-lg">{{ $pendingOrders->total() }}</span>
                    <span class="text-white/90 text-sm ml-1">Pesanan</span>
                </div>
            </div>
        </div>

        <div class="p-0">
            @if($pendingOrders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Kode</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Customer</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Waktu</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Pembayaran</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Total</th>
                            <th
                                class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pendingOrders as $order)
                        <tr class="hover:bg-orange-50/50 transition-all duration-150">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-2">
                                    <i class="bi bi-star-fill text-yellow-500 text-xs"></i>
                                    <span class="font-mono font-bold text-gray-800 text-sm">{{ $order->transaction_code
                                        }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="relative flex-shrink-0">
                                        <div
                                            class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center text-white font-bold text-sm shadow-md">
                                            {{ strtoupper(substr($order->user->name, 0, 1)) }}
                                        </div>
                                        <div
                                            class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 border-2 border-white rounded-full">
                                        </div>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-900 text-sm truncate">{{ $order->user->name }}
                                        </p>
                                        <p class="text-xs text-gray-500 flex items-center gap-1 truncate">
                                            <i class="bi bi-envelope text-gray-400"></i>
                                            <span class="truncate">{{ $order->user->email }}</span>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-sm">
                                    <p class="font-semibold text-gray-900 flex items-center gap-1.5">
                                        <i class="bi bi-calendar-fill text-gray-400 text-xs"></i>
                                        {{ $order->created_at->format('d M Y') }}
                                    </p>
                                    <p class="text-gray-500 text-xs flex items-center gap-1.5 mt-0.5">
                                        <i class="bi bi-clock-fill text-gray-400"></i>
                                        {{ $order->created_at->format('H:i') }}
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                @php
                                $paymentData = [
                                'cash' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'icon' =>
                                'cash-stack', 'label' => 'Tunai'],
                                'debit' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => 'bank', 'label'
                                => 'Transfer'],
                                'credit' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'icon' =>
                                'credit-card-fill', 'label' => 'Kartu'],
                                'qris' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-700', 'icon' => 'qr-code',
                                'label' => 'Qris'],
                                'e-wallet' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'icon' =>
                                'wallet2', 'label' => 'E-Wallet']
                                ];
                                $pm = $paymentData[$order->payment_method] ?? ['bg' => 'bg-gray-100', 'text' =>
                                'text-gray-700', 'icon' => 'wallet2', 'label' => 'Lainnya'];
                                @endphp
                                <span
                                    class="inline-flex items-center gap-2 {{ $pm['bg'] }} {{ $pm['text'] }} px-3 py-2 rounded-lg text-xs font-semibold shadow-sm">
                                    <i class="bi bi-{{ $pm['icon'] }}"></i>
                                    <span>{{ $pm['label'] }}</span>
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div>
                                    <p class="font-bold text-green-600 text-base">Rp {{
                                        number_format($order->total_amount, 0, ',', '.') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                        <i class="bi bi-bag-fill text-gray-400"></i>
                                        {{ $order->details->count() }} item
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" class="btn-view" data-order-id="{{ $order->id }}"
                                        title="Lihat Detail">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <button type="button" class="btn-confirm" data-order-id="{{ $order->id }}"
                                        data-payment-method="{{ $order->payment_method }}"
                                        data-total-amount="{{ $order->total_amount }}" title="Konfirmasi Pembayaran">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </button>
                                    <button type="button" class="btn-cancel" data-order-id="{{ $order->id }}"
                                        title="Batalkan Pesanan">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($pendingOrders->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $pendingOrders->links() }}
            </div>
            @endif
            @else
            <div class="text-center py-20">
                <div
                    class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-green-100 to-emerald-100 rounded-full mb-6 shadow-lg">
                    <i class="bi bi-check-circle-fill text-green-500 text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Tidak Ada Pesanan Pending</h3>
                <p class="text-gray-600 mb-6">Semua pesanan customer sudah diproses dengan baik!</p>
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white font-semibold rounded-xl transition-all shadow-md hover:shadow-lg">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Order Detail -->
<div id="orderDetailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4"
    style="z-index: 9998;">
    <div class="modal-content bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-6 text-white">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold flex items-center gap-2">
                    <i class="bi bi-receipt text-white"></i>
                    Detail Pesanan
                </h3>
                <button onclick="closeModal('orderDetailModal')"
                    class="text-white hover:text-gray-200 transition-all hover:scale-110" title="Tutup">
                    <i class="bi bi-x-lg text-2xl"></i>
                </button>
            </div>
        </div>
        <div id="orderDetailContent" class="p-6 overflow-y-auto max-h-[calc(90vh-100px)]">
            <div class="flex items-center justify-center py-12">
                <i class="bi bi-arrow-repeat text-4xl text-blue-500 animate-spin"></i>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirm Payment -->
<div id="confirmPaymentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4"
    style="z-index: 9999;">
    <div class="modal-content bg-white rounded-2xl shadow-2xl max-w-lg w-full">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6 text-white rounded-t-2xl">
            <h3 class="text-2xl font-bold flex items-center gap-2">
                <i class="bi bi-check-circle-fill text-white"></i>
                Konfirmasi Pembayaran
            </h3>
        </div>
        <form id="confirmPaymentForm" method="POST" class="p-6">
            @csrf
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-lg">
                <p class="text-blue-800 flex items-start gap-2">
                    <i class="bi bi-info-circle-fill mt-0.5 text-blue-600"></i>
                    <span class="text-sm">Pastikan customer sudah melakukan pembayaran sebelum konfirmasi.</span>
                </p>
            </div>
            <div id="cashPaymentSection" class="hidden space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Total Pembayaran</label>
                    <input type="text" id="totalAmount" readonly
                        class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg font-bold text-lg text-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Dibayar <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="paid_amount" id="paidAmount" step="0.01" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-gray-800">
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="bi bi-info-circle text-gray-400"></i> Masukkan jumlah uang yang dibayarkan customer
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kembalian</label>
                    <input type="text" id="changeAmount" readonly
                        class="w-full px-4 py-3 bg-green-50 border border-green-300 rounded-lg font-bold text-lg text-green-700">
                </div>
            </div>
            <div id="nonCashPaymentSection" class="hidden space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Total Pembayaran</label>
                    <input type="text" id="totalAmountNonCash" readonly
                        class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg font-bold text-lg text-gray-800">
                </div>
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                    <p class="text-green-800 flex items-start gap-2 text-sm">
                        <i class="bi bi-check-circle-fill mt-0.5 text-green-600"></i>
                        <span>Pastikan pembayaran telah diterima melalui metode yang dipilih customer sebelum
                            mengonfirmasi.</span>
                    </p>
                </div>
            </div>
            <div class="mt-6 flex gap-3">
                <button type="button" onclick="closeModal('confirmPaymentModal')"
                    class="flex-1 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg">
                    <i class="bi bi-x-lg mr-2"></i>Batal
                </button>
                <button type="submit"
                    class="flex-1 px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg transition-all shadow-lg hover:shadow-xl">
                    <i class="bi bi-check-circle-fill mr-2"></i>Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Cancel Order -->
<div id="cancelOrderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4"
    style="z-index: 9999;">
    <div class="modal-content bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="bg-gradient-to-r from-red-500 to-pink-600 p-6 text-white rounded-t-2xl">
            <h3 class="text-2xl font-bold flex items-center gap-2">
                <i class="bi bi-x-circle-fill text-white"></i>
                Batalkan Pesanan
            </h3>
        </div>
        <form id="cancelOrderForm" method="POST" class="p-6">
            @csrf
            <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-r-lg p-4 mb-4">
                <p class="text-yellow-800 flex items-start gap-2">
                    <i class="bi bi-exclamation-triangle-fill mt-0.5 text-yellow-600"></i>
                    <span class="text-sm">Stok produk akan dikembalikan setelah pesanan dibatalkan.</span>
                </p>
            </div>
            <p class="text-gray-700 mb-6 font-medium">Apakah Anda yakin ingin membatalkan pesanan ini?</p>
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('cancelOrderModal')"
                    class="flex-1 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg">
                    <i class="bi bi-arrow-left mr-2"></i>Tidak
                </button>
                <button type="submit"
                    class="flex-1 px-6 py-3 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-lg transition-all shadow-lg hover:shadow-xl">
                    <i class="bi bi-x-circle-fill mr-2"></i>Ya, Batalkan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Notification badge animation */
    @keyframes ping {

        75%,
        100% {
            transform: scale(2);
            opacity: 0;
        }
    }

    .animate-ping {
        animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite;
    }

    /* Action Buttons - Simple and Clean */
    .btn-view,
    .btn-confirm,
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.5rem;
        font-size: 1rem;
        font-weight: 500;
        transition: all 0.15s ease-in-out;
        cursor: pointer;
        border: none;
        outline: none;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }

    .btn-view {
        background-color: #3b82f6;
        color: white;
    }

    .btn-view:hover {
        background-color: #2563eb;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .btn-confirm {
        background-color: #22c55e;
        color: white;
    }

    .btn-confirm:hover {
        background-color: #16a34a;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .btn-cancel {
        background-color: #ef4444;
        color: white;
    }

    .btn-cancel:hover {
        background-color: #dc2626;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .btn-view:active,
    .btn-confirm:active,
    .btn-cancel:active {
        transform: translateY(0);
    }

    .btn-view:disabled,
    .btn-confirm:disabled,
    .btn-cancel:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .btn-view i,
    .btn-confirm i,
    .btn-cancel i {
        pointer-events: none;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }

    /* Enhanced modal styles */
    #confirmPaymentModal .modal-content,
    #orderDetailModal .modal-content,
    #cancelOrderModal .modal-content {
        animation: modalFadeIn 0.3s ease-out;
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(-20px);
        }

        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    /* Better table responsiveness */
    @media (max-width: 768px) {
        .overflow-x-auto table {
            font-size: 0.875rem;
        }

        .px-6 {
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }

    /* Loading animation */
    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .animate-spin {
        animation: spin 1s linear infinite;
    }

    /* Ensure table rows don't interfere with button clicks */
    tbody tr {
        position: relative;
    }

    tbody tr:hover {
        background-color: rgba(255, 237, 213, 0.3);
    }
</style>
@endpush

@push('scripts')
<script>
    const ordersData = @json($pendingOrders->items());
    const csrfToken = document.querySelector('meta[name="csrf-token")')?.getAttribute('content') || '{{ csrf_token() }}';

    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('hidden');
            // Reset form if closing payment modal
            if (modalId === 'confirmPaymentModal') {
                const form = document.getElementById('confirmPaymentForm');
                if (form) {
                    form.reset();
                    document.getElementById('cashPaymentSection')?.classList.add('hidden');
                    document.getElementById('nonCashPaymentSection')?.classList.add('hidden');
                }
            }
        }
    }

    function showLoading(message = 'Memproses...') {
        const loadingDiv = document.createElement('div');
        loadingDiv.id = 'loadingOverlay';
        loadingDiv.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center';
        loadingDiv.style.zIndex = '10000';
        loadingDiv.innerHTML = `
            <div class="bg-white rounded-2xl p-8 shadow-2xl text-center">
                <i class="bi bi-arrow-repeat text-5xl text-blue-500 mb-4 animate-spin inline-block"></i>
                <p class="text-gray-700 font-semibold text-lg">${message}</p>
            </div>
        `;
        document.body.appendChild(loadingDiv);
    }

    function hideLoading() {
        const loading = document.getElementById('loadingOverlay');
        if (loading) {
            loading.remove();
        }
    }

    function viewOrderDetail(orderId) {
        const order = ordersData.find(o => o.id === orderId);
        if (!order) {
            alert('❌ Data pesanan tidak ditemukan');
            return;
        }

        const paymentMethodLabels = {
            'cash': '<i class="bi bi-cash-stack"></i> Tunai',
            'debit': '<i class="bi bi-bank"></i> Transfer',
            'credit': '<i class="bi bi-credit-card-fill"></i> Kartu',
            'qris': '<i class="bi bi-qr-code"></i> Qris',
            'e-wallet': '<i class="bi bi-wallet2"></i> E-Wallet'
        };

        const content = `
            <div class="space-y-6">
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 border-2 border-blue-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h6 class="text-sm font-semibold text-gray-600 mb-3 flex items-center gap-2">
                                <i class="bi bi-file-text-fill"></i> Informasi Pesanan
                            </h6>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Kode:</span>
                                    <span class="font-mono font-bold text-gray-800">${order.transaction_code}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Customer:</span>
                                    <span class="font-semibold text-gray-800">${order.user.name}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Email:</span>
                                    <span class="text-gray-800 text-xs">${order.user.email}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tanggal:</span>
                                    <span class="text-gray-800">${new Date(order.created_at).toLocaleString('id-ID', {dateStyle: 'medium', timeStyle: 'short'})}</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-sm font-semibold text-gray-600 mb-3 flex items-center gap-2">
                                <i class="bi bi-credit-card-fill"></i> Pembayaran
                            </h6>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Metode:</span>
                                    <span class="font-semibold">${paymentMethodLabels[order.payment_method] || order.payment_method}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Total:</span>
                                    <span class="font-bold text-green-600 text-xl">Rp ${formatNumber(order.total_amount)}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Status:</span>
                                    <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">
                                        <i class="bi bi-clock-fill"></i> Pending
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h6 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="bi bi-cart-fill text-purple-500"></i> Detail Produk
                    </h6>
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Produk</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase">Qty</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Harga</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                ${order.details.map(detail => `
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm font-medium text-gray-800">${detail.product.name}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="inline-flex items-center justify-center w-8 h-8 bg-purple-100 text-purple-700 rounded-full font-bold text-sm">
                                                ${detail.quantity}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm text-gray-700">Rp ${formatNumber(detail.price)}</td>
                                        <td class="px-4 py-3 text-right text-sm font-semibold text-gray-800">Rp ${formatNumber(detail.subtotal)}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                            <tfoot class="bg-gradient-to-r from-green-50 to-emerald-50">
                                <tr>
                                    <td colspan="3" class="px-4 py-4 text-right font-bold text-gray-800 uppercase">Total:</td>
                                    <td class="px-4 py-4 text-right font-bold text-green-600 text-xl">Rp ${formatNumber(order.total_amount)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="flex gap-3 pt-4 border-t">
                    <button type="button" onclick="closeModal('orderDetailModal')" class="flex-1 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-all">
                        <i class="bi bi-x-lg mr-2"></i>Tutup
                    </button>
                    <button type="button" onclick="closeModal('orderDetailModal'); setTimeout(() => approveOrder(${order.id}, '${order.payment_method}', ${order.total_amount}), 200);" 
                        class="flex-1 px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg transition-all shadow-lg hover:shadow-xl">
                        <i class="bi bi-check-circle-fill mr-2"></i>Konfirmasi Pembayaran
                    </button>
                </div>
            </div>
        `;

        document.getElementById('orderDetailContent').innerHTML = content;
        document.getElementById('orderDetailModal').classList.remove('hidden');
    }

    function approveOrder(orderId, paymentMethod, totalAmount) {
        console.log('🎯 approveOrder called with:', { orderId, paymentMethod, totalAmount });
        
        try {
            // Prevent double clicks - menggunakan selector yang benar
            const allButtons = document.querySelectorAll('.btn-view, .btn-confirm, .btn-cancel');
            allButtons.forEach(btn => btn.disabled = true);
            
            const form = document.getElementById('confirmPaymentForm');
            if (!form) {
                console.error('❌ Form tidak ditemukan');
                alert('Terjadi kesalahan: Form tidak ditemukan');
                allButtons.forEach(btn => btn.disabled = false);
                return;
            }

            // Set form action using route() helper
            const confirmRoute = "{{ route('admin.pending-orders.confirm', ['id' => ':ORDER_ID']) }}";
            form.action = confirmRoute.replace(':ORDER_ID', orderId);
            
            console.log('🔗 Form action set to:', form.action);

            const cashSection = document.getElementById('cashPaymentSection');
            const nonCashSection = document.getElementById('nonCashPaymentSection');

            if (!cashSection || !nonCashSection) {
                console.error('❌ Section form tidak ditemukan');
                alert('Terjadi kesalahan: Section form tidak ditemukan');
                allButtons.forEach(btn => btn.disabled = false);
                return;
            }

            // Reset form first
            form.reset();

            if (paymentMethod === 'cash') {
                cashSection.classList.remove('hidden');
                nonCashSection.classList.add('hidden');
                
                const totalInput = document.getElementById('totalAmount');
                const paidInput = document.getElementById('paidAmount');
                
                if (totalInput && paidInput) {
                    totalInput.value = 'Rp ' + formatNumber(totalAmount);
                    paidInput.value = totalAmount;
                    
                    // Calculate change immediately
                    setTimeout(() => {
                        calculateChange();
                        paidInput.focus();
                        paidInput.select();
                    }, 100);
                }
            } else {
                cashSection.classList.add('hidden');
                nonCashSection.classList.remove('hidden');
                
                const totalNonCash = document.getElementById('totalAmountNonCash');
                if (totalNonCash) {
                    totalNonCash.value = 'Rp ' + formatNumber(totalAmount);
                }
            }

            const modal = document.getElementById('confirmPaymentModal');
            modal.classList.remove('hidden');
            
            // Re-enable buttons after modal opens
            setTimeout(() => {
                allButtons.forEach(btn => btn.disabled = false);
            }, 300);
            
            console.log('✅ Modal konfirmasi dibuka untuk order:', orderId, 'Method:', paymentMethod);
        } catch (error) {
            console.error('❌ Error in approveOrder:', error);
            alert('Terjadi kesalahan saat membuka form konfirmasi: ' + error.message);
            document.querySelectorAll('.action-btn').forEach(btn => btn.disabled = false);
        }
    }

    function cancelOrder(orderId) {
        console.log('🗑️ cancelOrder called with:', orderId);
        
        try {
            // Prevent double clicks - menggunakan selector yang benar
            const allButtons = document.querySelectorAll('.btn-view, .btn-confirm, .btn-cancel');
            allButtons.forEach(btn => btn.disabled = true);
            
            const form = document.getElementById('cancelOrderForm');
            if (!form) {
                console.error('❌ Cancel form tidak ditemukan');
                alert('Terjadi kesalahan: Form tidak ditemukan');
                allButtons.forEach(btn => btn.disabled = false);
                return;
            }

            // Set form action using route() helper
            const cancelRoute = "{{ route('admin.pending-orders.cancel', ['id' => ':ORDER_ID']) }}";
            form.action = cancelRoute.replace(':ORDER_ID', orderId);
            
            console.log('🔗 Cancel form action set to:', form.action);
            
            const modal = document.getElementById('cancelOrderModal');
            modal.classList.remove('hidden');
            
            // Re-enable buttons after modal opens
            setTimeout(() => {
                allButtons.forEach(btn => btn.disabled = false);
            }, 300);
            
            console.log('✅ Modal pembatalan dibuka untuk order:', orderId);
        } catch (error) {
            console.error('❌ Error in cancelOrder:', error);
            alert('Terjadi kesalahan saat membuka form pembatalan: ' + error.message);
            document.querySelectorAll('.btn-view, .btn-confirm, .btn-cancel').forEach(btn => btn.disabled = false);
        }
    }

    function calculateChange() {
        try {
            const totalInput = document.getElementById('totalAmount');
            const paidInput = document.getElementById('paidAmount');
            const changeInput = document.getElementById('changeAmount');

            if (!totalInput || !paidInput || !changeInput) {
                return;
            }

            const totalAmount = parseFloat(totalInput.value.replace(/[^0-9]/g, '')) || 0;
            const paidAmount = parseFloat(paidInput.value) || 0;
            const change = paidAmount - totalAmount;

            changeInput.value = change >= 0 ? 'Rp ' + formatNumber(change) : 'Rp 0';

            if (change < 0) {
                changeInput.classList.add('border-red-300', 'bg-red-50', 'text-red-700');
                changeInput.classList.remove('border-green-300', 'bg-green-50', 'text-green-700');
            } else {
                changeInput.classList.remove('border-red-300', 'bg-red-50', 'text-red-700');
                changeInput.classList.add('border-green-300', 'bg-green-50', 'text-green-700');
            }
        } catch (error) {
            console.error('Error in calculateChange:', error);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ Pending Orders Page Loaded');
        console.log('📦 Orders Data:', ordersData.length, 'items');
        console.log('🔐 CSRF Token:', csrfToken ? 'Present' : 'Missing');

        // Setup action buttons dengan event listener yang lebih simple dan reliable
        const viewButtons = document.querySelectorAll('.btn-view');
        const confirmButtons = document.querySelectorAll('.btn-confirm');
        const cancelButtons = document.querySelectorAll('.btn-cancel');
        
        console.log('🔘 Found buttons:', {
            view: viewButtons.length,
            confirm: confirmButtons.length,
            cancel: cancelButtons.length
        });

        // View buttons
        viewButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.disabled) return;
                const orderId = parseInt(this.dataset.orderId);
                console.log('👁️ View clicked:', orderId);
                viewOrderDetail(orderId);
            });
        });

        // Confirm buttons
        confirmButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.disabled) return;
                const orderId = parseInt(this.dataset.orderId);
                const paymentMethod = this.dataset.paymentMethod;
                const totalAmount = parseFloat(this.dataset.totalAmount);
                console.log('✅ Confirm clicked:', orderId, paymentMethod);
                approveOrder(orderId, paymentMethod, totalAmount);
            });
        });

        // Cancel buttons
        cancelButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.disabled) return;
                const orderId = parseInt(this.dataset.orderId);
                console.log('❌ Cancel clicked:', orderId);
                cancelOrder(orderId);
            });
        });
        
        console.log('✅ All event listeners attached successfully!');

        // Setup paid amount input listener
        const paidAmountInput = document.getElementById('paidAmount');
        if (paidAmountInput) {
            paidAmountInput.addEventListener('input', calculateChange);
            
            // Only allow numbers and decimal point
            paidAmountInput.addEventListener('keydown', function(e) {
                const allowedKeys = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'Home', 'End'];
                const isNumber = (e.key >= '0' && e.key <= '9');
                const isDecimal = (e.key === '.' && !this.value.includes('.'));
                const isCtrlCmd = e.ctrlKey || e.metaKey;
                
                if (!allowedKeys.includes(e.key) && !isNumber && !isDecimal && !isCtrlCmd) {
                    e.preventDefault();
                }
            });
        }

        // Setup confirm payment form submission
        const confirmForm = document.getElementById('confirmPaymentForm');
        if (confirmForm) {
            confirmForm.addEventListener('submit', function(e) {
                const formAction = this.action;
                
                if (!formAction || formAction.includes(':ORDER_ID')) {
                    e.preventDefault();
                    alert('❌ Error: Form action tidak valid. Silakan refresh halaman dan coba lagi.');
                    console.error('Invalid form action:', formAction);
                    return false;
                }
                
                console.log('📝 Submitting form to:', formAction);
                
                const cashSection = document.getElementById('cashPaymentSection');
                const paidInput = document.getElementById('paidAmount');
                const totalInput = document.getElementById('totalAmount');
                
                // Validate cash payment
                if (cashSection && !cashSection.classList.contains('hidden')) {
                    if (!paidInput || !totalInput) {
                        e.preventDefault();
                        alert('❌ Form tidak lengkap!');
                        return false;
                    }

                    const paid = parseFloat(paidInput.value) || 0;
                    const total = parseFloat(totalInput.value.replace(/[^0-9]/g, '')) || 0;
                    
                    if (paid === 0) {
                        e.preventDefault();
                        alert('❌ Jumlah pembayaran harus diisi!');
                        paidInput.focus();
                        return false;
                    }

                    if (paid < total) {
                        e.preventDefault();
                        alert('❌ Jumlah bayar (Rp ' + formatNumber(paid) + ') tidak boleh kurang dari total (Rp ' + formatNumber(total) + ')!');
                        paidInput.focus();
                        paidInput.select();
                        return false;
                    }

                    console.log('💰 Payment validated - Paid:', paid, 'Total:', total, 'Change:', (paid - total));
                }
                
                // Show loading
                showLoading('Memproses pembayaran...');
                console.log('✅ Form validation passed, submitting...');
                
                // Let the form submit naturally
                return true;
            });
        }

        // Setup cancel order form submission
        const cancelForm = document.getElementById('cancelOrderForm');
        if (cancelForm) {
            cancelForm.addEventListener('submit', function(e) {
                const formAction = this.action;
                
                if (!formAction || formAction.includes(':ORDER_ID')) {
                    e.preventDefault();
                    alert('❌ Error: Form action tidak valid. Silakan refresh halaman dan coba lagi.');
                    console.error('Invalid cancel form action:', formAction);
                    return false;
                }
                
                console.log('🗑️ Canceling order:', formAction);
                
                showLoading('Membatalkan pesanan...');
                console.log('✅ Submitting cancellation...');
                
                // Let the form submit naturally
                return true;
            });
        }

        // Keyboard shortcuts - ESC to close modals
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal('orderDetailModal');
                closeModal('confirmPaymentModal');
                closeModal('cancelOrderModal');
            }
        });

        // Click outside modal to close
        const modals = ['orderDetailModal', 'confirmPaymentModal', 'cancelOrderModal'];
        modals.forEach(function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeModal(modalId);
                    }
                });
            }
        });

        // Animate success alerts
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('success') || document.querySelector('.bg-green-50')) {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.animate-fade-in');
                alerts.forEach(alert => {
                    alert.style.opacity = '0';
                    alert.style.animation = 'fadeIn 0.5s ease-in-out forwards';
                });
            }, 100);
        }

        console.log('✅ All event listeners initialized successfully');
    });
</script>
@endpush