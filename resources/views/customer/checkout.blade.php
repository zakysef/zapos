<x-customer-layout>
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-credit-card-fill mr-2" style="color: #E53888;"></i>
            Checkout
        </h1>
        <p class="text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
            Selesaikan pesanan Anda
        </p>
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

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
        <p class="text-red-800 font-semibold mb-2" style="font-family: 'Poppins', sans-serif;">
            <i class="bi bi-exclamation-triangle-fill mr-2"></i>Terjadi kesalahan:
        </p>
        <ul class="list-disc list-inside text-red-700">
            @foreach($errors->all() as $error)
            <li style="font-family: 'Poppins', sans-serif;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            @php
            $isDirectCheckout = session()->has('direct_cart');
            $formAction = $isDirectCheckout
            ? route('customer.checkout.direct.process')
            : route('customer.checkout.process');
            @endphp

            <!-- Debug Info (Hidden in Production) -->
            @if(config('app.debug'))
            <div class="mb-4 p-3 bg-yellow-50 border-l-4 border-yellow-500 rounded text-xs">
                <p class="font-semibold text-yellow-800">Debug Info:</p>
                <p class="text-yellow-700">Checkout Type: {{ $isDirectCheckout ? 'Direct Checkout' : 'Regular Cart' }}</p>
                <p class="text-yellow-700">Form Action: {{ $formAction }}</p>
                <p class="text-yellow-700">Cart Items: {{ count($cart) }}</p>
            </div>
            @endif

            <form action="{{ $formAction }}" method="POST" id="checkoutForm">
                @csrf

                <!-- Customer Info -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-person-fill mr-2" style="color: #E53888;"></i>
                        Informasi Pelanggan
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2" style="font-family: 'Poppins', sans-serif;">Nama</label>
                            <input type="text" value="{{ auth()->user()->name }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50" style="font-family: 'Poppins', sans-serif;">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2" style="font-family: 'Poppins', sans-serif;">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50" style="font-family: 'Poppins', sans-serif;">
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-wallet2 mr-2" style="color: #E53888;"></i>
                        Metode Pembayaran
                    </h2>
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50">
                            <input type="radio" name="payment_method" value="cash" required class="w-4 h-4 text-pink-600" onchange="hidePaymentInfo()">
                            <div class="ml-3 flex items-center">
                                <i class="bi bi-cash-coin text-2xl mr-3" style="color: #AC1754;"></i>
                                <div>
                                    <div class="font-semibold text-gray-800" style="font-family: 'Poppins', sans-serif;">Tunai</div>
                                    <div class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Bayar dengan uang tunai</div>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50">
                            <input type="radio" name="payment_method" value="transfer" class="w-4 h-4 text-pink-600" onchange="showPaymentModal('transfer')">
                            <div class="ml-3 flex items-center">
                                <i class="bi bi-bank text-2xl mr-3" style="color: #E53888;"></i>
                                <div>
                                    <div class="font-semibold text-gray-800" style="font-family: 'Poppins', sans-serif;">Transfer Bank</div>
                                    <div class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Transfer ke rekening toko</div>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50">
                            <input type="radio" name="payment_method" value="card" class="w-4 h-4 text-pink-600" onchange="hidePaymentInfo()">
                            <div class="ml-3 flex items-center">
                                <i class="bi bi-credit-card text-2xl mr-3" style="color: #F37199;"></i>
                                <div>
                                    <div class="font-semibold text-gray-800" style="font-family: 'Poppins', sans-serif;">Kartu Debit/Kredit</div>
                                    <div class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Bayar dengan kartu</div>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50">
                            <input type="radio" name="payment_method" value="ewallet" class="w-4 h-4 text-pink-600" onchange="showPaymentModal('ewallet')">
                            <div class="ml-3 flex items-center">
                                <i class="bi bi-phone text-2xl mr-3" style="color: #F37199;"></i>
                                <div>
                                    <div class="font-semibold text-gray-800" style="font-family: 'Poppins', sans-serif;">E-Wallet</div>
                                    <div class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif; font-weight: 300;">OVO, GoPay, DANA, ShopeePay</div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Transfer Bank Info Box -->
                    <div id="transferInfo" class="hidden mt-4 p-4 bg-gradient-to-r from-pink-50 to-purple-50 border-2 border-pink-300 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-3 flex items-center" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-bank mr-2" style="color: #E53888;"></i>
                            Informasi Transfer Bank
                        </h3>
                        <div class="space-y-3">
                            @if($setting->bank_name_1 && $setting->bank_account_1)
                            <div class="bg-white p-3 rounded-lg">
                                <p class="text-xs text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif;">{{ $setting->bank_name_1 }}</p>
                                <p class="font-mono font-bold text-lg text-gray-800">{{ $setting->bank_account_1 }}</p>
                                <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">a.n. {{ $setting->bank_holder_1 ?: $setting->store_name }}</p>
                            </div>
                            @endif
                            @if($setting->bank_name_2 && $setting->bank_account_2)
                            <div class="bg-white p-3 rounded-lg">
                                <p class="text-xs text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif;">{{ $setting->bank_name_2 }}</p>
                                <p class="font-mono font-bold text-lg text-gray-800">{{ $setting->bank_account_2 }}</p>
                                <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">a.n. {{ $setting->bank_holder_2 ?: $setting->store_name }}</p>
                            </div>
                            @endif
                            @if(!$setting->bank_name_1 && !$setting->bank_name_2)
                            <p class="text-sm text-gray-500" style="font-family: 'Poppins', sans-serif;">Informasi rekening belum diatur</p>
                            @endif
                        </div>
                        <p class="text-xs text-blue-800 mt-3 p-2 bg-blue-50 rounded" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-info-circle-fill mr-1"></i>
                            Silakan transfer sesuai total pembayaran
                        </p>
                    </div>

                    <!-- E-Wallet Info Box -->
                    <div id="ewalletInfo" class="hidden mt-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-3 flex items-center" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-phone mr-2" style="color: #E53888;"></i>
                            Pembayaran E-Wallet
                        </h3>
                        <div class="text-center">
                            @if($setting->qr_code_image)
                            <div class="mb-3">
                                <p class="text-sm text-gray-600 mb-2" style="font-family: 'Poppins', sans-serif;">Scan QR Code</p>
                                <div class="inline-block p-3 bg-white rounded-lg border-2 border-gray-200">
                                    <img src="{{ $setting->qr_code_url }}" alt="QR Code" class="w-40 h-40 object-contain">
                                </div>
                            </div>
                            @endif
                            @if($setting->ewallet_name && $setting->ewallet_number)
                            <div class="bg-white p-3 rounded-lg">
                                <p class="text-xs text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif;">{{ $setting->ewallet_name }}</p>
                                <p class="font-mono font-bold text-lg text-gray-800">{{ $setting->ewallet_number }}</p>
                                <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">a.n. {{ $setting->ewallet_holder ?: $setting->store_name }}</p>
                            </div>
                            @endif
                            @if(!$setting->qr_code_image && !$setting->ewallet_number)
                            <p class="text-sm text-gray-500" style="font-family: 'Poppins', sans-serif;">Informasi e-wallet belum diatur</p>
                            @endif
                        </div>
                        <p class="text-xs text-blue-800 mt-3 p-2 bg-blue-50 rounded text-center" style="font-family: 'Poppins', sans-serif;">
                            <i class="bi bi-info-circle-fill mr-1"></i>
                            Setelah transfer, konfirmasi ke kasir
                        </p>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-bag-check-fill mr-2" style="color: #E53888;"></i>
                        Item Pesanan ({{ count($cart) }})
                    </h2>
                    <div class="space-y-3">
                        @foreach($cart as $item)
                        <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-lg">
                            @php
                            // Get proper image URL
                            $imageUrl = asset('images/no-image.png');
                            if (isset($item['image']) && $item['image']) {
                            if (filter_var($item['image'], FILTER_VALIDATE_URL)) {
                            $imageUrl = $item['image'];
                            } else {
                            $imageUrl = asset('storage/' . $item['image']);
                            }
                            }
                            @endphp
                            <img src="{{ $imageUrl }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded-lg shadow-sm">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-800" style="font-family: 'Poppins', sans-serif;">{{ $item['name'] }}</h3>
                                <p class="text-sm text-gray-600" style="font-family: 'Poppins', sans-serif;">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full px-6 py-4 rounded-lg text-white font-bold text-lg gradient-pink hover:opacity-90 transition shadow-lg" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-check-circle-fill mr-2"></i>
                    Konfirmasi Pesanan
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-800 mb-6" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-receipt mr-2" style="color: #E53888;"></i>
                    Ringkasan
                </h2>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span style="font-family: 'Poppins', sans-serif;">Subtotal ({{ count($cart) }} item)</span>
                        <span class="font-semibold" style="font-family: 'Poppins', sans-serif;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    @if($setting->tax_rate > 0)
                    <div class="flex justify-between text-gray-600">
                        <span style="font-family: 'Poppins', sans-serif;">Pajak ({{ $setting->tax_rate }}%)</span>
                        <span class="font-semibold" style="font-family: 'Poppins', sans-serif;">Rp {{ number_format($total * ($setting->tax_rate / 100), 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="border-t pt-3">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-800" style="font-family: 'Poppins', sans-serif;">Total Bayar</span>
                            <span class="text-2xl font-bold" style="color: #AC1754; font-family: 'Poppins', sans-serif;">
                                Rp {{ number_format($total * (1 + ($setting->tax_rate / 100)), 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                    <div class="flex items-start">
                        <i class="bi bi-info-circle-fill text-blue-500 text-xl mr-3 mt-0.5"></i>
                        <p class="text-sm text-blue-800" style="font-family: 'Poppins', sans-serif; font-weight: 300;">
                            Pesanan akan diproses setelah pembayaran dikonfirmasi oleh kasir
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Transfer Bank Info -->
    <div id="transferModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
            <div class="gradient-pink p-6 text-white rounded-t-2xl">
                <h3 class="text-xl font-bold flex items-center" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-bank mr-2"></i>
                    Informasi Transfer Bank
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @if($setting->bank_name_1 && $setting->bank_account_1)
                    <div class="bg-gradient-to-r from-pink-50 to-purple-50 p-4 rounded-lg border-2 border-pink-200">
                        <p class="text-xs text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif; font-weight: 600;">{{ $setting->bank_name_1 }}</p>
                        <p class="font-mono font-bold text-xl text-gray-800 my-2">{{ $setting->bank_account_1 }}</p>
                        <p class="text-sm text-gray-700" style="font-family: 'Poppins', sans-serif;">a.n. {{ $setting->bank_holder_1 ?: $setting->store_name }}</p>
                    </div>
                    @endif
                    @if($setting->bank_name_2 && $setting->bank_account_2)
                    <div class="bg-gradient-to-r from-pink-50 to-purple-50 p-4 rounded-lg border-2 border-pink-200">
                        <p class="text-xs text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif; font-weight: 600;">{{ $setting->bank_name_2 }}</p>
                        <p class="font-mono font-bold text-xl text-gray-800 my-2">{{ $setting->bank_account_2 }}</p>
                        <p class="text-sm text-gray-700" style="font-family: 'Poppins', sans-serif;">a.n. {{ $setting->bank_holder_2 ?: $setting->store_name }}</p>
                    </div>
                    @endif
                    @if(!$setting->bank_name_1 && !$setting->bank_name_2)
                    <p class="text-sm text-gray-500 text-center py-4" style="font-family: 'Poppins', sans-serif;">Informasi rekening belum diatur</p>
                    @endif
                </div>

                <div class="mt-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
                    <p class="text-sm text-blue-800" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-info-circle-fill mr-2"></i>
                        <strong>Total yang harus ditransfer:</strong><br>
                        <span class="text-2xl font-bold" style="color: #AC1754;">Rp {{ number_format($total * (1 + ($setting->tax_rate / 100)), 0, ',', '.') }}</span>
                    </p>
                </div>

                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-300 rounded text-xs text-yellow-800" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-exclamation-triangle-fill mr-1"></i>
                    Pesanan akan diproses setelah pembayaran dikonfirmasi oleh kasir
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="closeTransferModal()" class="flex-1 px-4 py-3 bg-gray-200 hover:bg-gray-300 rounded-lg font-semibold transition" style="font-family: 'Poppins', sans-serif;">
                        Batal
                    </button>
                    <button type="button" onclick="confirmTransferPayment()" class="flex-1 px-4 py-3 gradient-pink text-white rounded-lg font-semibold hover:opacity-90 transition" style="font-family: 'Poppins', sans-serif;">
                        Saya Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for E-Wallet Info -->
    <div id="ewalletModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
            <div class="gradient-pink p-6 text-white rounded-t-2xl">
                <h3 class="text-xl font-bold flex items-center" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-phone mr-2"></i>
                    Pembayaran E-Wallet
                </h3>
            </div>
            <div class="p-6">
                <div class="text-center">
                    @if($setting->qr_code_image)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-3 font-semibold" style="font-family: 'Poppins', sans-serif;">Scan QR Code untuk pembayaran</p>
                        <div class="inline-block p-4 bg-gradient-to-br from-pink-50 to-purple-50 rounded-xl border-4 border-pink-200 shadow-lg">
                            <img src="{{ $setting->qr_code_url }}" alt="QR Code" class="w-48 h-48 object-contain">
                        </div>
                    </div>
                    @endif

                    @if($setting->ewallet_name && $setting->ewallet_number)
                    <div class="mt-4 bg-gradient-to-r from-green-50 to-emerald-50 p-4 rounded-lg border-2 border-green-200">
                        <p class="text-xs text-gray-600 mb-1" style="font-family: 'Poppins', sans-serif; font-weight: 600;">{{ $setting->ewallet_name }}</p>
                        <p class="font-mono font-bold text-xl text-gray-800 my-2">{{ $setting->ewallet_number }}</p>
                        <p class="text-sm text-gray-700" style="font-family: 'Poppins', sans-serif;">a.n. {{ $setting->ewallet_holder ?: $setting->store_name }}</p>
                    </div>
                    @endif

                    @if(!$setting->qr_code_image && !$setting->ewallet_number)
                    <p class="text-sm text-gray-500 py-4" style="font-family: 'Poppins', sans-serif;">Informasi e-wallet belum diatur</p>
                    @endif
                </div>

                <div class="mt-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
                    <p class="text-sm text-blue-800" style="font-family: 'Poppins', sans-serif;">
                        <i class="bi bi-info-circle-fill mr-2"></i>
                        <strong>Total yang harus dibayar:</strong><br>
                        <span class="text-2xl font-bold" style="color: #AC1754;">Rp {{ number_format($total * (1 + ($setting->tax_rate / 100)), 0, ',', '.') }}</span>
                    </p>
                </div>

                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-300 rounded text-xs text-yellow-800" style="font-family: 'Poppins', sans-serif;">
                    <i class="bi bi-exclamation-triangle-fill mr-1"></i>
                    Pesanan akan diproses setelah pembayaran dikonfirmasi oleh kasir
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="closeEwalletModal()" class="flex-1 px-4 py-3 bg-gray-200 hover:bg-gray-300 rounded-lg font-semibold transition" style="font-family: 'Poppins', sans-serif;">
                        Batal
                    </button>
                    <button type="button" onclick="confirmEwalletPayment()" class="flex-1 px-4 py-3 gradient-pink text-white rounded-lg font-semibold hover:opacity-90 transition" style="font-family: 'Poppins', sans-serif;">
                        Saya Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let selectedPaymentMethod = null;

        // Show payment modal (Transfer or E-Wallet)
        function showPaymentModal(type) {
            if (type === 'transfer') {
                document.getElementById('transferModal').classList.remove('hidden');
            } else if (type === 'ewallet') {
                document.getElementById('ewalletModal').classList.remove('hidden');
            }
        }

        // Hide payment info
        function hidePaymentInfo() {
            // Just hide inline info boxes (not used anymore with modal)
            const transferInfo = document.getElementById('transferInfo');
            const ewalletInfo = document.getElementById('ewalletInfo');
            if (transferInfo) transferInfo.classList.add('hidden');
            if (ewalletInfo) ewalletInfo.classList.add('hidden');
        }

        // Close Transfer Modal
        function closeTransferModal() {
            document.getElementById('transferModal').classList.add('hidden');
            // Uncheck the radio button
            const transferRadio = document.querySelector('input[name="payment_method"][value="transfer"]');
            if (transferRadio) transferRadio.checked = false;
        }

        // Confirm Transfer Payment
        function confirmTransferPayment() {
            selectedPaymentMethod = 'transfer';
            document.getElementById('transferModal').classList.add('hidden');
            // Keep radio checked
            showPaymentConfirmation('Transfer Bank');
        }

        // Close E-Wallet Modal
        function closeEwalletModal() {
            document.getElementById('ewalletModal').classList.add('hidden');
            // Uncheck the radio button
            const ewalletRadio = document.querySelector('input[name="payment_method"][value="ewallet"]');
            if (ewalletRadio) ewalletRadio.checked = false;
        }

        // Confirm E-Wallet Payment
        function confirmEwalletPayment() {
            selectedPaymentMethod = 'ewallet';
            document.getElementById('ewalletModal').classList.add('hidden');
            // Keep radio checked
            showPaymentConfirmation('E-Wallet');
        }

        // Show payment confirmation message
        function showPaymentConfirmation(methodName) {
            // Create temporary notification
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
            notification.innerHTML = `<i class="bi bi-check-circle-fill mr-2"></i>Metode ${methodName} dipilih`;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 2000);
        }

        // Hide payment info when cash or card is selected
        document.addEventListener('DOMContentLoaded', function() {
            const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
            paymentRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.value === 'cash' || this.value === 'card') {
                        hidePaymentInfo();
                        selectedPaymentMethod = this.value;
                    }
                });
            });

            // Form validation before submit
            const checkoutForm = document.getElementById('checkoutForm');
            if (checkoutForm) {
                checkoutForm.addEventListener('submit', function(e) {
                    const selectedPayment = document.querySelector('input[name="payment_method"]:checked');

                    if (!selectedPayment) {
                        e.preventDefault();
                        alert('Silakan pilih metode pembayaran terlebih dahulu');
                        return false;
                    }

                    // Show loading state
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2"></i>Memproses...';
                    }
                });
            }

            // Close modals when clicking outside
            document.getElementById('transferModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeTransferModal();
                }
            });

            document.getElementById('ewalletModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeEwalletModal();
                }
            });

            // Close modals with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeTransferModal();
                    closeEwalletModal();
                }
            });
        });
    </script>
    @endpush
</x-customer-layout>