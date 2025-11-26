@extends('layouts.pos')

@section('title', 'Konfirmasi Pembayaran Customer')

@section('content')
<div class="min-h-screen pb-8">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-credit-card-2-front mr-2" style="color: #E53888;"></i>
                    Konfirmasi Pembayaran Customer
                </h1>
                <p class="text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
                    Kelola dan konfirmasi pembayaran dari pesanan customer
                </p>
            </div>
            <a href="{{ route('cashier.dashboard') }}" class="px-6 py-3 bg-pink-100 hover:bg-pink-200 text-pink-600 rounded-lg font-semibold transition">
                <i class="bi bi-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg">
        <p class="text-green-800 font-semibold" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-check-circle-fill mr-2"></i>{{ session('success') }}
        </p>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
        <p class="text-red-800 font-semibold" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-exclamation-circle-fill mr-2"></i>{{ session('error') }}
        </p>
    </div>
    @endif

    <!-- Pending Orders Card -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">
                <i class="bi bi-clock-history mr-2" style="color: #E53888;"></i>
                Pesanan Menunggu Konfirmasi
            </h2>
            <span class="px-4 py-2 bg-orange-100 text-orange-700 rounded-full font-bold">
                {{ $pendingOrders->total() }} Pesanan
            </span>
        </div>

        @if($pendingOrders->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b-2 border-gray-200">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kode Transaksi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pembayaran</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Total</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Detail</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($pendingOrders as $order)
                    <tr class="hover:bg-pink-50 transition">
                        <td class="px-4 py-4">
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full font-mono text-sm font-semibold">
                                {{ $order->transaction_code }}
                            </span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 to-purple-500 flex items-center justify-center text-white font-bold mr-3">
                                    {{ substr($order->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-800" style="font-family: 'Poppins', sans-serif;">{{ $order->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="font-semibold text-gray-800" style="font-family: 'Poppins', sans-serif;">
                                {{ $order->created_at->format('d M Y') }}
                            </div>
                            <div class="text-xs text-gray-500">{{ $order->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-4 py-4">
                            @if($order->payment_method === 'cash')
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                <i class="bi bi-cash"></i> Tunai
                            </span>
                            @elseif($order->payment_method === 'debit')
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                <i class="bi bi-bank"></i> Transfer
                            </span>
                            @elseif($order->payment_method === 'credit')
                            <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-semibold">
                                <i class="bi bi-credit-card"></i> Kartu
                            </span>
                            @else
                            <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold">
                                <i class="bi bi-phone"></i> E-Wallet
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-right">
                            <div class="text-lg font-bold text-green-600" style="font-family: 'Poppins', sans-serif;">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </div>
                            <div class="text-xs text-gray-500">{{ $order->details->count() }} item</div>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <button class="btn-show-detail px-4 py-2 bg-pink-100 text-pink-700 hover:bg-pink-200 rounded-lg font-semibold transition" data-order-id="{{ $order->id }}">
                                <i class="bi bi-eye"></i> Lihat
                            </button>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <button class="btn-confirm-payment px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold transition"
                                    data-order-id="{{ $order->id }}"
                                    data-payment-method="{{ $order->payment_method }}"
                                    data-total-amount="{{ $order->total_amount }}">
                                    <i class="bi bi-check-circle"></i> Konfirmasi
                                </button>
                                <button class="btn-cancel-order px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition" data-order-id="{{ $order->id }}">
                                    <i class="bi bi-x-circle"></i> Batalkan
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $pendingOrders->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <i class="bi bi-check-circle text-green-500" style="font-size: 5rem;"></i>
            <h3 class="mt-4 text-xl font-bold text-gray-700" style="font-family: 'Poppins', sans-serif;">
                Tidak ada pesanan yang menunggu konfirmasi
            </h3>
            <p class="text-gray-500 mt-2" style="font-family: 'Poppins', sans-serif;">
                Semua pesanan customer sudah diproses
            </p>
        </div>
        @endif
    </div>
</div>

<!-- Modal Order Detail -->
<div id="orderDetailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
        <div class="gradient-pink p-6 text-white rounded-t-2xl sticky top-0 z-10">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-receipt mr-2"></i>Detail Pesanan
                </h3>
                <button type="button" class="close-modal px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition" data-modal="orderDetailModal">
                    <i class="bi bi-x-lg text-2xl"></i>
                </button>
            </div>
        </div>
        <div id="orderDetailContent" class="p-6">
            <div class="flex items-center justify-center py-12">
                <i class="fas fa-spinner fa-spin text-4xl text-pink-500"></i>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirm Payment -->
<div id="confirmPaymentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <form id="confirmPaymentForm" method="POST">
            @csrf
            <div class="bg-green-500 p-6 text-white rounded-t-2xl">
                <h3 class="text-2xl font-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-check-circle mr-2"></i>Konfirmasi Pembayaran
                </h3>
            </div>
            <div class="p-6">
                <div id="cashPaymentSection" class="hidden">
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Total Pembayaran</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50" id="totalAmount" readonly>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Dibayar <span class="text-red-500">*</span></label>
                        <input type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg" name="paid_amount" id="paidAmount" step="0.01" required>
                        <p class="text-xs text-gray-500 mt-1">Masukkan jumlah uang yang dibayarkan customer</p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kembalian</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-green-50 font-bold text-green-700" id="changeAmount" readonly>
                    </div>
                </div>
                <div id="nonCashPaymentSection" class="hidden">
                    <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
                        <p class="text-blue-800" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-info-circle mr-2"></i>
                            Pastikan customer sudah melakukan pembayaran sebelum konfirmasi.
                        </p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Total Pembayaran</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50" id="totalAmountNonCash" readonly>
                    </div>
                </div>
                <p class="text-gray-600 mb-4" style="font-family: 'Poppins', sans-serif;">
                    Apakah Anda yakin ingin mengkonfirmasi pembayaran ini?
                </p>
            </div>
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                <button type="button" class="close-modal px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition" data-modal="confirmPaymentModal">
                    Batal
                </button>
                <button type="submit" class="px-6 py-3 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold transition">
                    <i class="bi bi-check-circle mr-2"></i>Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Cancel Order -->
<div id="cancelOrderModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <form id="cancelOrderForm" method="POST">
            @csrf
            <div class="bg-red-500 p-6 text-white rounded-t-2xl">
                <h3 class="text-2xl font-bold" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-x-circle mr-2"></i>Batalkan Pesanan
                </h3>
            </div>
            <div class="p-6">
                <div class="mb-4 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg">
                    <p class="text-yellow-800" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-exclamation-triangle mr-2"></i>
                        Stok produk akan dikembalikan setelah pesanan dibatalkan.
                    </p>
                </div>
                <p class="text-gray-700" style="font-family: 'Poppins', sans-serif;">
                    Apakah Anda yakin ingin membatalkan pesanan ini?
                </p>
            </div>
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                <button type="button" class="close-modal px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition" data-modal="cancelOrderModal">
                    Tidak
                </button>
                <button type="submit" class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition">
                    <i class="bi bi-x-circle mr-2"></i>Ya, Batalkan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const ordersData = @json($pendingOrders - > items());

    // Event delegation for show detail buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-show-detail')) {
            const button = e.target.closest('.btn-show-detail');
            const orderId = parseInt(button.dataset.orderId);
            showOrderDetail(orderId);
        }

        if (e.target.closest('.btn-confirm-payment')) {
            const button = e.target.closest('.btn-confirm-payment');
            const orderId = parseInt(button.dataset.orderId);
            const paymentMethod = button.dataset.paymentMethod;
            const totalAmount = parseFloat(button.dataset.totalAmount);
            confirmPayment(orderId, paymentMethod, totalAmount);
        }

        if (e.target.closest('.btn-cancel-order')) {
            const button = e.target.closest('.btn-cancel-order');
            const orderId = parseInt(button.dataset.orderId);
            cancelOrder(orderId);
        }

        if (e.target.closest('.close-modal')) {
            const button = e.target.closest('.close-modal');
            const modalId = button.dataset.modal;
            closeModal(modalId);
        }
    });

    function showOrderDetail(orderId) {
        const order = ordersData.find(o => o.id === orderId);
        if (!order) return;

        const content = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-gradient-to-r from-pink-50 to-purple-50 p-4 rounded-lg border-2 border-pink-200">
                <h3 class="font-bold text-gray-800 mb-3 flex items-center" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-info-circle mr-2" style="color: #E53888;"></i>Informasi Pesanan
                </h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-sm">Kode:</span>
                        <span class="font-mono font-bold text-sm">${order.transaction_code}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-sm">Customer:</span>
                        <span class="font-semibold text-sm">${order.user.name}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-sm">Email:</span>
                        <span class="text-sm">${order.user.email}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-sm">Tanggal:</span>
                        <span class="text-sm">${new Date(order.created_at).toLocaleString('id-ID')}</span>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-4 rounded-lg border-2 border-green-200">
                <h3 class="font-bold text-gray-800 mb-3 flex items-center" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-credit-card mr-2" style="color: #10b981;"></i>Pembayaran
                </h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-sm">Metode:</span>
                        <span class="font-semibold text-sm capitalize">${order.payment_method}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-sm">Total:</span>
                        <span class="font-bold text-green-600 text-lg">Rp ${formatNumber(order.total_amount)}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-sm">Status:</span>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">Pending</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="border-t-2 border-gray-200 pt-4">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center" style="font-family: 'Poppins', sans-serif;">
                <i class="bi bi-bag-check mr-2" style="color: #E53888;"></i>Detail Produk
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Produk</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600">Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600">Harga</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        ${order.details.map(detail => `
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold text-gray-800">${detail.product.name}</td>
                                <td class="px-4 py-3 text-center font-bold">${detail.quantity}</td>
                                <td class="px-4 py-3 text-right">Rp ${formatNumber(detail.price)}</td>
                                <td class="px-4 py-3 text-right font-bold">Rp ${formatNumber(detail.subtotal)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                    <tfoot>
                        <tr class="bg-gradient-to-r from-pink-500 to-purple-500 text-white font-bold">
                            <td colspan="3" class="px-4 py-3 text-right">TOTAL:</td>
                            <td class="px-4 py-3 text-right text-xl">Rp ${formatNumber(order.total_amount)}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    `;

        document.getElementById('orderDetailContent').innerHTML = content;
        document.getElementById('orderDetailModal').classList.remove('hidden');
    }

    function confirmPayment(orderId, paymentMethod, totalAmount) {
        const form = document.getElementById('confirmPaymentForm');
        form.action = `/cashier/pending-orders/${orderId}/confirm`;

        if (paymentMethod === 'cash') {
            document.getElementById('cashPaymentSection').classList.remove('hidden');
            document.getElementById('nonCashPaymentSection').classList.add('hidden');
            document.getElementById('totalAmount').value = 'Rp ' + formatNumber(totalAmount);
            document.getElementById('paidAmount').value = totalAmount;
            calculateChange();
        } else {
            document.getElementById('cashPaymentSection').classList.add('hidden');
            document.getElementById('nonCashPaymentSection').classList.remove('hidden');
            document.getElementById('totalAmountNonCash').value = 'Rp ' + formatNumber(totalAmount);
        }

        document.getElementById('confirmPaymentModal').classList.remove('hidden');
    }

    function cancelOrder(orderId) {
        const form = document.getElementById('cancelOrderForm');
        form.action = `/cashier/pending-orders/${orderId}/cancel`;
        document.getElementById('cancelOrderModal').classList.remove('hidden');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    function calculateChange() {
        const totalAmount = parseFloat(document.getElementById('totalAmount').value.replace(/[^0-9]/g, ''));
        const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;
        const change = paidAmount - totalAmount;
        document.getElementById('changeAmount').value = change >= 0 ? 'Rp ' + formatNumber(change) : 'Rp 0';
    }

    const paidAmountInput = document.getElementById('paidAmount');
    if (paidAmountInput) {
        paidAmountInput.addEventListener('input', calculateChange);
    }

    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    // Close modals when clicking outside
    ['orderDetailModal', 'confirmPaymentModal', 'cancelOrderModal'].forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(modalId);
                }
            });
        }
    });

    // Close modals with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            ['orderDetailModal', 'confirmPaymentModal', 'cancelOrderModal'].forEach(closeModal);
        }
    });
</script>
@endpush