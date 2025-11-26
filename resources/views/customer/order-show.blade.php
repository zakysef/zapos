<x-customer-layout>
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('customer.orders') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800 mb-4 transition" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-arrow-left mr-2"></i>
            Kembali ke Pesanan
        </a>
        <h1 class="text-3xl font-bold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-receipt mr-2" style="color: #E53888;"></i>
            Detail Pesanan
        </h1>
        <p class="text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
            {{ $order->transaction_code }}
        </p>
    </div>

    <!-- Success Message for New Order -->
    @if(session('success'))
    <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-400 rounded-xl p-6 shadow-lg">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <i class="bi bi-check-circle-fill text-green-600 text-4xl"></i>
            </div>
            <div class="ml-4 flex-1">
                <h3 class="text-xl font-bold text-green-800 mb-2" style="font-family: 'Poppins', sans-serif;">
                    Pesanan Berhasil Dibuat!
                </h3>
                <p class="text-green-700 mb-3" style="font-family: 'Poppins', sans-serif;">
                    {{ session('success') }}
                </p>
                <div class="bg-white rounded-lg p-4 border border-green-200">
                    <p class="text-sm font-semibold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-info-circle-fill mr-2 text-blue-500"></i>Langkah Selanjutnya:
                    </p>
                    <ol class="list-decimal list-inside text-sm text-gray-700 space-y-1" style="font-family: 'Poppins', sans-serif;">
                        @if($order->payment_method === 'debit' || $order->payment_method === 'qris')
                        <li>Lakukan pembayaran sesuai metode yang dipilih</li>
                        <li>Konfirmasi ke kasir bahwa Anda sudah melakukan pembayaran</li>
                        @endif
                        <li>Tunggu kasir/admin mengkonfirmasi pembayaran Anda</li>
                        <li>Pesanan akan diproses setelah pembayaran dikonfirmasi</li>
                        <li>Anda akan menerima notifikasi saat pesanan siap</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Info -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-info-circle-fill mr-2" style="color: #E53888;"></i>
                    Informasi Pesanan
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif;">Kode Transaksi</p>
                        <p class="font-bold text-gray-800" style="font-family: 'Poppins', sans-serif; color: #AC1754;">{{ $order->transaction_code }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif;">Tanggal</p>
                        <p class="font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif;">Metode Pembayaran</p>
                        <p class="font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">{{ ucfirst($order->payment_method) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif;">Status</p>
                        @if($order->status === 'completed')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-green-800 bg-green-100" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-check-circle-fill mr-1"></i>Selesai
                        </span>
                        @elseif($order->status === 'pending')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-yellow-800 bg-yellow-100" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-clock-fill mr-1"></i>Menunggu Konfirmasi
                        </span>
                        @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-gray-800 bg-gray-100" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-info-circle-fill mr-1"></i>{{ ucfirst($order->status) }}
                        </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-bag-check-fill mr-2" style="color: #E53888;"></i>
                    Item Pesanan
                </h2>
                <div class="space-y-4">
                    @foreach($order->details as $detail)
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                        <img src="{{ $detail->product->image_url }}" alt="{{ $detail->product->name }}" class="w-20 h-20 object-cover rounded-lg">
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800 mb-1" style="font-family: 'Poppins', sans-serif;">{{ $detail->product->name }}</h3>
                            <p class="text-sm text-gray-600 mb-2" style="font-family: 'Poppins', sans-serif;">{{ $detail->product->category->name }}</p>
                            <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">
                                {{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-800 mb-6" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-calculator mr-2" style="color: #E53888;"></i>
                    Ringkasan
                </h2>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span style="font-family: 'Poppins', sans-serif;">Subtotal</span>
                        <span class="font-semibold" style="font-family: 'Poppins', sans-serif;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span style="font-family: 'Poppins', sans-serif;">Pajak</span>
                        <span class="font-semibold" style="font-family: 'Poppins', sans-serif;">Rp 0</span>
                    </div>
                    <div class="border-t pt-3">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">Total</span>
                            <span class="text-2xl font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($order->status === 'pending')
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-lg mb-4">
                    <div class="flex items-start">
                        <i class="bi bi-exclamation-triangle-fill text-yellow-500 text-xl mr-3 mt-0.5"></i>
                        <div>
                            <p class="font-semibold text-yellow-800 mb-1" style="font-family: 'Poppins', sans-serif;">Menunggu Konfirmasi Pembayaran</p>
                            <p class="text-sm text-yellow-700" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
                                Pesanan Anda sedang menunggu konfirmasi pembayaran dari kasir/admin
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Payment Instructions based on method -->
                @if($order->payment_method === 'debit')
                <div class="bg-gradient-to-r from-pink-50 to-purple-50 border-2 border-pink-200 rounded-lg p-4 mb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-bank mr-2" style="color: #E53888;"></i>
                        Informasi Transfer Bank
                    </h3>
                    @if($order->transaction->setting ?? false)
                    @php $setting = $order->transaction->setting; @endphp
                    @else
                    @php $setting = \App\Models\Setting::first(); @endphp
                    @endif

                    @if($setting && $setting->bank_name_1 && $setting->bank_account_1)
                    <div class="bg-white p-3 rounded-lg mb-2">
                        <p class="text-xs text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif; font-weight: 600;">{{ $setting->bank_name_1 }}</p>
                        <p class="font-mono font-bold text-lg text-gray-800">{{ $setting->bank_account_1 }}</p>
                        <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">a.n. {{ $setting->bank_holder_1 ?: $setting->store_name }}</p>
                    </div>
                    @endif

                    @if($setting && $setting->bank_name_2 && $setting->bank_account_2)
                    <div class="bg-white p-3 rounded-lg">
                        <p class="text-xs text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif; font-weight: 600;">{{ $setting->bank_name_2 }}</p>
                        <p class="font-mono font-bold text-lg text-gray-800">{{ $setting->bank_account_2 }}</p>
                        <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">a.n. {{ $setting->bank_holder_2 ?: $setting->store_name }}</p>
                    </div>
                    @endif

                    <div class="mt-3 p-2 bg-blue-50 rounded text-xs text-blue-800" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-info-circle-fill mr-1"></i>
                        Transfer tepat sesuai total: <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                </div>
                @elseif($order->payment_method === 'qris')
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-lg p-4 mb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-phone mr-2" style="color: #E53888;"></i>
                        Pembayaran E-Wallet
                    </h3>
                    @if($order->transaction->setting ?? false)
                    @php $setting = $order->transaction->setting; @endphp
                    @else
                    @php $setting = \App\Models\Setting::first(); @endphp
                    @endif

                    @if($setting && $setting->qr_code_image)
                    <div class="text-center mb-3">
                        <p class="text-sm text-gray-600 mb-2" style="font-family: 'Poppins', sans-serif; font-weight: 600;">Scan QR Code</p>
                        <div class="inline-block p-3 bg-white rounded-lg border-2 border-gray-200">
                            <img src="{{ $setting->qr_code_url }}" alt="QR Code" class="w-32 h-32 object-contain">
                        </div>
                    </div>
                    @endif

                    @if($setting && $setting->ewallet_name && $setting->ewallet_number)
                    <div class="bg-white p-3 rounded-lg">
                        <p class="text-xs text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif; font-weight: 600;">{{ $setting->ewallet_name }}</p>
                        <p class="font-mono font-bold text-lg text-gray-800">{{ $setting->ewallet_number }}</p>
                        <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">a.n. {{ $setting->ewallet_holder ?: $setting->store_name }}</p>
                    </div>
                    @endif

                    <div class="mt-3 p-2 bg-blue-50 rounded text-xs text-blue-800" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-info-circle-fill mr-1"></i>
                        Total pembayaran: <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                </div>
                @endif
                @else
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg mb-4">
                    <div class="flex items-start">
                        <i class="bi bi-check-circle-fill text-green-500 text-xl mr-3 mt-0.5"></i>
                        <div>
                            <p class="font-semibold text-green-800 mb-1" style="font-family: 'Poppins', sans-serif;">Pembayaran Berhasil</p>
                            <p class="text-sm text-green-700" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
                                Terima kasih! Pesanan Anda telah dikonfirmasi
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <button onclick="window.print()" class="w-full px-6 py-3 rounded-lg border-2 font-semibold text-gray-700 hover:bg-gray-50 transition" style="border-color: #E53888; font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-printer-fill mr-2"></i>
                    Cetak Struk
                </button>
            </div>
        </div>
    </div>
</x-customer-layout>