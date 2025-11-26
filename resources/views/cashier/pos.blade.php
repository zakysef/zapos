@extends('layouts.pos')

@section('title', 'POS - Point of Sale')

@section('content')
<div class="pos-container">
    <!-- Left Side - Product Area (60%) -->
    <div class="product-area custom-scrollbar">
        <!-- Top Bar -->
        <div class="sticky top-0 bg-white z-40 border-b shadow-sm">
            <div class="p-4">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/ZA-POS.png') }}" alt="ZA-POS" class="h-10 rounded-lg">
                        <div>
                            <h1 class="text-xl font-bold text-gray-800">Point of Sale</h1>
                            <p class="text-xs text-gray-600">{{ auth()->user()->name }} - {{ now()->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <a href="{{ route('cashier.dashboard') }}"
                            class="px-4 py-2 bg-pink-100 hover:bg-pink-200 text-pink-600 rounded-lg text-sm font-semibold transition">
                            <i class="fas fa-arrow-left mr-2"></i>Dashboard
                        </a>
                        <a href="{{ route('cashier.transactions') }}"
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-semibold transition">
                            <i class="fas fa-history mr-2"></i>Riwayat
                        </a>
                    </div>
                </div>

                <!-- Search & Barcode Input -->
                <div class="flex gap-3">
                    <div class="flex-1 relative">
                        <input type="text" id="searchInput"
                            placeholder="Cari produk berdasarkan nama..."
                            class="w-full pl-10 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:border-pink-500 focus:ring-2 focus:ring-pink-200 text-lg"
                            onkeyup="searchProducts()">
                        <i class="fas fa-search absolute left-3 top-4 text-gray-400 text-xl"></i>
                    </div>
                    <div class="flex-1 relative">
                        <input type="text" id="barcodeInput"
                            placeholder="Scan barcode..."
                            class="w-full pl-10 pr-4 py-3 border-2 border-gray-300 rounded-lg focus:border-pink-500 focus:ring-2 focus:ring-pink-200 text-lg">
                        <i class="fas fa-barcode absolute left-3 top-4 text-gray-400 text-xl"></i>
                    </div>
                    <button onclick="openCategoryFilter()"
                        class="px-6 py-3 bg-pink-500 hover:bg-pink-600 text-white rounded-lg font-semibold transition">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                </div>

                <!-- Category Tabs -->
                <div class="flex gap-2 mt-3 overflow-x-auto pb-2">
                    <button type="button" onclick="filterCategory('all')"
                        class="category-tab active px-4 py-2 bg-pink-500 text-white rounded-lg text-sm font-semibold whitespace-nowrap">
                        Semua
                    </button>
                    @foreach($categories as $category)
                    <button type="button" onclick="filterCategory('{{ $category->id }}')"
                        class="category-tab px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold whitespace-nowrap">
                        {{ $category->name }}
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="p-4">
            <div id="productsGrid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($products as $product)
                <div class="product-card bg-white rounded-xl shadow-md overflow-hidden cursor-pointer hover:shadow-xl transition"
                    data-category="{{ $product->category_id }}"
                    data-name="{{ strtolower($product->name) }}"
                    data-id="{{ $product->id }}"
                    data-product-name="{{ $product->name }}"
                    data-price="{{ $product->price }}"
                    data-discounted="{{ $product->discounted_price ?? $product->price }}"
                    data-has-discount="{{ $product->has_discount ? 'true' : 'false' }}"
                    data-stock="{{ $product->stock }}"
                    onclick="addToCartFromCard(this)">
                    <div class="relative h-32 bg-gray-100">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                            class="w-full h-full object-cover">

                        <!-- Discount Badge - Top Right dengan Gradient -->
                        @if($product->has_discount)
                        <div class="absolute top-2 right-2 bg-gradient-to-r from-green-500 to-green-600 text-white text-xs px-3 py-1 rounded-full font-bold shadow-lg">
                            <i class="fas fa-tag mr-1"></i>{{ $product->discount_label }}
                        </div>
                        @elseif($product->stock <= 5)
                            <div class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full font-semibold">
                            Stok: {{ $product->stock }}
                    </div>
                    @endif
                </div>
                <div class="p-3">
                    <h4 class="font-bold text-gray-800 text-sm line-clamp-2 mb-1">{{ $product->name }}</h4>
                    <p class="text-xs text-gray-500 mb-2">{{ $product->category->name }}</p>
                    @if($product->has_discount)
                    <div class="flex items-center gap-2">
                        <p class="text-xs text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="text-lg font-bold text-green-600">Rp {{ number_format($product->discounted_price, 0, ',', '.') }}</p>
                    </div>
                    @else
                    <p class="text-lg font-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Right Side - Cart Area (40%) -->
<div class="cart-area">
    <!-- Cart Header -->
    <div class="p-6 border-b border-gray-700">
        <h2 class="text-2xl font-bold text-white mb-2">Keranjang Belanja</h2>
        <p class="text-gray-400 text-sm" id="cartItemCount">0 item</p>
    </div>

    <!-- Cart Items -->
    <div class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-3" id="cartItems">
        <div class="text-center text-gray-500 py-20">
            <i class="fas fa-shopping-cart text-6xl mb-4 opacity-30"></i>
            <p>Keranjang masih kosong</p>
            <p class="text-sm mt-2">Scan produk untuk memulai transaksi</p>
        </div>
    </div>

    <!-- Cart Summary -->
    <div class="p-6 border-t border-gray-700 space-y-4">
        <!-- Subtotal -->
        <div class="flex justify-between text-gray-300">
            <span>Subtotal</span>
            <span class="font-semibold" id="subtotal">Rp 0</span>
        </div>

        <!-- Discount -->
        <div class="flex justify-between text-gray-300">
            <span>Diskon</span>
            <div class="flex items-center gap-2">
                <input type="number" id="discountInput" value="0" min="0"
                    class="w-20 px-2 py-1 bg-gray-700 border border-gray-600 rounded text-white text-right text-sm"
                    onchange="calculateTotal()">
                <span>%</span>
            </div>
        </div>

        <!-- Tax -->
        <div class="flex justify-between text-gray-300">
            <span>Pajak ({{ $taxRate }}%)</span>
            <span class="font-semibold" id="tax">Rp 0</span>
        </div>

        <!-- Total -->
        <div class="flex justify-between text-2xl font-bold text-white pt-4 border-t border-gray-700">
            <span>TOTAL</span>
            <span class="text-primary" id="total">Rp 0</span>
        </div>

        <!-- Action Buttons -->
        <div class="grid grid-cols-2 gap-3 pt-4">
            <button onclick="clearCart()"
                class="py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                <i class="fas fa-trash mr-2"></i>Batal
            </button>
            <button onclick="openPaymentModal()"
                class="btn-checkout py-3 text-white rounded-lg font-semibold" id="checkoutBtn" disabled>
                <i class="fas fa-check mr-2"></i>Bayar
            </button>
        </div>
    </div>
</div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="hidden fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl p-6 max-w-lg w-full mx-auto max-h-[90vh] overflow-y-auto">
        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-cash-register text-pink-500 mr-2"></i>
            Pembayaran
        </h3>

        <!-- Payment Method -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Metode Pembayaran</label>
            <div class="grid grid-cols-2 gap-2">
                <button onclick="selectPayment('cash')"
                    class="payment-method active p-3 border-2 border-pink-500 rounded-lg text-center transition">
                    <i class="fas fa-money-bill-wave text-xl text-pink-500 mb-1"></i>
                    <p class="font-semibold text-sm text-gray-800">Cash</p>
                </button>
                <button onclick="selectPayment('debit')"
                    class="payment-method p-3 border-2 border-gray-300 rounded-lg text-center transition">
                    <i class="fas fa-credit-card text-xl text-gray-400 mb-1"></i>
                    <p class="font-semibold text-sm text-gray-800">Debit Card</p>
                </button>
                <button onclick="selectPayment('credit')"
                    class="payment-method p-3 border-2 border-gray-300 rounded-lg text-center transition">
                    <i class="fas fa-credit-card text-xl text-gray-400 mb-1"></i>
                    <p class="font-semibold text-sm text-gray-800">Credit Card</p>
                </button>
                <button onclick="selectPayment('ewallet')"
                    class="payment-method p-3 border-2 border-gray-300 rounded-lg text-center transition">
                    <i class="fas fa-wallet text-xl text-gray-400 mb-1"></i>
                    <p class="font-semibold text-sm text-gray-800">E-Wallet</p>
                </button>
            </div>
        </div>

        <!-- Payment Info for Non-Cash Methods -->
        <div id="posPaymentInfo" class="hidden mb-4 p-4 bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg border-2 border-pink-200">
            <h4 class="font-bold text-gray-800 mb-3 text-sm">
                <i class="fas fa-info-circle mr-2 text-pink-500"></i>
                Informasi Pembayaran
            </h4>
            <div id="posTransferInfo" class="hidden space-y-2">
                <div class="bg-white p-3 rounded-lg">
                    <p class="text-xs text-gray-600 mb-1">Bank BCA</p>
                    <p class="font-mono font-bold text-base text-gray-800">1234567890</p>
                    <p class="text-xs text-gray-600">a.n. Toko ZA-POS</p>
                </div>
                <div class="bg-white p-3 rounded-lg">
                    <p class="text-xs text-gray-600 mb-1">Bank Mandiri</p>
                    <p class="font-mono font-bold text-base text-gray-800">0987654321</p>
                    <p class="text-xs text-gray-600">a.n. Toko ZA-POS</p>
                </div>
            </div>
            <div id="posEwalletInfo" class="hidden">
                <div class="bg-white p-3 rounded-lg text-center">
                    <p class="text-xs text-gray-600 mb-2">Scan QR Code</p>
                    <div class="inline-block p-3 bg-gray-100 rounded-lg">
                        <i class="fas fa-qrcode text-5xl text-gray-800"></i>
                    </div>
                    <p class="text-xs text-gray-600 mt-2">atau transfer ke</p>
                    <p class="font-mono font-bold text-base text-gray-800">0812-3456-7890</p>
                    <p class="text-xs text-gray-600">a.n. Toko ZA-POS</p>
                </div>
            </div>
            <div id="posCardInfo" class="hidden">
                <div class="bg-white p-3 rounded-lg text-center">
                    <i class="fas fa-credit-card text-3xl text-gray-400 mb-2"></i>
                    <p class="text-xs text-gray-600">Gunakan mesin EDC untuk pembayaran kartu</p>
                </div>
            </div>
        </div>

        <!-- Total -->
        <div class="mb-4 p-4 bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg border-2 border-pink-200">
            <p class="text-sm text-gray-600 mb-1">Total Pembayaran</p>
            <p class="text-2xl font-bold text-primary" id="modalTotal">Rp 0</p>
        </div>

        <!-- Cash Payment Details -->
        <div id="cashPayment" class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Dibayar</label>
            <input type="number" id="paidAmount"
                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-pink-500 text-lg font-bold"
                placeholder="0" onkeyup="calculateChange()">

            <div class="mt-3 p-3 bg-green-50 rounded-lg border-2 border-green-200">
                <div class="flex justify-between items-center">
                    <span class="text-gray-700 text-sm font-semibold">Kembalian</span>
                    <span class="text-xl font-bold text-green-600" id="change">Rp 0</span>
                </div>
            </div>

            <!-- Quick Amount Buttons -->
            <div class="grid grid-cols-3 gap-2 mt-3">
                <button onclick="quickAmount(50000)" class="numpad-btn py-2 rounded-lg text-sm">50K</button>
                <button onclick="quickAmount(100000)" class="numpad-btn py-2 rounded-lg text-sm">100K</button>
                <button onclick="quickAmount(200000)" class="numpad-btn py-2 rounded-lg text-sm">200K</button>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-2 pt-2">
            <button onclick="closePaymentModal()"
                class="flex-1 py-2.5 bg-gray-200 hover:bg-gray-300 rounded-lg font-semibold transition text-sm">
                <i class="fas fa-times mr-1"></i> Batal
            </button>
            <button onclick="processPayment()"
                class="flex-1 btn-checkout py-2.5 text-white rounded-lg font-semibold text-sm">
                <i class="fas fa-check mr-1"></i> Proses Pembayaran
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let cart = [];
    let selectedPayment = 'cash';
    let totalAmount = 0;
    const taxRate = parseFloat('{{ $taxRate }}');

    // Add product to cart from card click
    function addToCartFromCard(card) {
        try {
            // Get data from attributes
            const product = {
                id: parseInt(card.getAttribute('data-id')),
                name: card.getAttribute('data-product-name'),
                price: parseFloat(card.getAttribute('data-price')),
                discounted_price: parseFloat(card.getAttribute('data-discounted')),
                has_discount: card.getAttribute('data-has-discount') === 'true',
                stock: parseInt(card.getAttribute('data-stock'))
            };

            // Validate required fields
            if (!product.id || !product.name || !product.price || !product.stock) {
                console.error('Invalid product data:', product);
                alert('Data produk tidak lengkap. Silakan refresh halaman.');
                return;
            }

            console.log('Adding product to cart:', product);
            addToCart(product);
        } catch (error) {
            console.error('Error adding product to cart:', error);
            alert('Gagal menambahkan produk. Error: ' + error.message);
        }
    }

    // Add product to cart
    function addToCart(product) {
        // Validate stock
        if (!product.stock || product.stock <= 0) {
            alert('Stok produk habis!');
            return;
        }

        const existingItem = cart.find(item => item.id === product.id);

        // Use discounted price if available, otherwise use regular price
        const finalPrice = product.has_discount && product.discounted_price ?
            parseFloat(product.discounted_price) :
            parseFloat(product.price);

        const hasDiscount = product.has_discount || false;

        if (existingItem) {
            if (existingItem.qty < product.stock) {
                existingItem.qty++;
                updateCart();
            } else {
                alert('Stok tidak mencukupi!');
                return;
            }
        } else {
            cart.push({
                id: product.id,
                name: product.name,
                price: finalPrice,
                original_price: parseFloat(product.price),
                has_discount: hasDiscount,
                qty: 1,
                max_stock: product.stock
            });
            updateCart();
        }
    }

    // Update cart display
    function updateCart() {
        const cartItemsEl = document.getElementById('cartItems');
        const cartItemCount = document.getElementById('cartItemCount');
        const checkoutBtn = document.getElementById('checkoutBtn');

        if (cart.length === 0) {
            cartItemsEl.innerHTML = `
            <div class="text-center text-gray-500 py-20">
                <i class="fas fa-shopping-cart text-6xl mb-4 opacity-30"></i>
                <p>Keranjang masih kosong</p>
            </div>
        `;
            checkoutBtn.disabled = true;
            checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            cartItemsEl.innerHTML = cart.map(item => `
            <div class="cart-item rounded-lg p-4">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <h4 class="font-semibold text-white">${item.name}</h4>
                        <p class="text-sm text-gray-400">Rp ${item.price.toLocaleString('id-ID')}</p>
                    </div>
                    <button onclick="removeFromCart(${item.id})" class="text-red-400 hover:text-red-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <button onclick="updateQty(${item.id}, -1)" 
                            class="w-8 h-8 bg-gray-700 hover:bg-gray-600 rounded text-white">-</button>
                        <span class="w-12 text-center text-white font-bold">${item.qty}</span>
                        <button onclick="updateQty(${item.id}, 1)" 
                            class="w-8 h-8 bg-gray-700 hover:bg-gray-600 rounded text-white">+</button>
                    </div>
                    <p class="text-lg font-bold text-primary">
                        Rp ${(item.price * item.qty).toLocaleString('id-ID')}
                    </p>
                </div>
            </div>
        `).join('');

            checkoutBtn.disabled = false;
            checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
        cartItemCount.textContent = `${totalItems} item${totalItems > 1 ? 's' : ''}`;

        calculateTotal();
    }

    // Update quantity
    function updateQty(productId, change) {
        const item = cart.find(i => i.id === productId);
        if (!item) return;

        const newQty = item.qty + change;

        if (newQty <= 0) {
            removeFromCart(productId);
            return;
        }

        if (newQty > item.max_stock) {
            alert('Stok tidak mencukupi!');
            return;
        }

        item.qty = newQty;
        updateCart();
    }

    // Remove from cart
    function removeFromCart(productId) {
        cart = cart.filter(item => item.id !== productId);
        updateCart();
    }

    // Clear cart
    function clearCart() {
        if (cart.length > 0 && !confirm('Yakin ingin membatalkan transaksi?')) return;
        cart = [];
        updateCart();
    }

    // Calculate total
    function calculateTotal() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const discount = parseFloat(document.getElementById('discountInput').value) || 0;
        const discountAmount = subtotal * (discount / 100);
        const afterDiscount = subtotal - discountAmount;
        const tax = afterDiscount * (taxRate / 100);
        const total = afterDiscount + tax;

        totalAmount = total;

        document.getElementById('subtotal').textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
        document.getElementById('tax').textContent = `Rp ${tax.toLocaleString('id-ID')}`;
        document.getElementById('total').textContent = `Rp ${total.toLocaleString('id-ID')}`;
        document.getElementById('modalTotal').textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }

    // Open payment modal
    function openPaymentModal() {
        if (cart.length === 0) return;
        document.getElementById('paymentModal').classList.remove('hidden');
        document.getElementById('paidAmount').focus();
    }

    // Close payment modal
    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
    }

    // Select payment method
    function selectPayment(method) {
        selectedPayment = method;
        document.querySelectorAll('.payment-method').forEach(el => {
            el.classList.remove('active', 'border-pink-500');
            el.classList.add('border-gray-300');
        });
        event.target.closest('.payment-method').classList.add('active', 'border-pink-500');
        event.target.closest('.payment-method').classList.remove('border-gray-300');

        // Show/hide cash payment details
        document.getElementById('cashPayment').style.display = method === 'cash' ? 'block' : 'none';

        // Show/hide payment info for non-cash
        const posPaymentInfo = document.getElementById('posPaymentInfo');
        const posTransferInfo = document.getElementById('posTransferInfo');
        const posEwalletInfo = document.getElementById('posEwalletInfo');
        const posCardInfo = document.getElementById('posCardInfo');

        if (method !== 'cash') {
            posPaymentInfo.classList.remove('hidden');

            // Hide all
            posTransferInfo.classList.add('hidden');
            posEwalletInfo.classList.add('hidden');
            posCardInfo.classList.add('hidden');

            // Show relevant
            if (method === 'debit' || method === 'credit') {
                posCardInfo.classList.remove('hidden');
            } else if (method === 'ewallet') {
                posEwalletInfo.classList.remove('hidden');
            }
        } else {
            posPaymentInfo.classList.add('hidden');
        }
    }

    // Quick amount
    function quickAmount(amount) {
        document.getElementById('paidAmount').value = amount;
        calculateChange();
    }

    // Calculate change
    function calculateChange() {
        const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
        const change = paid - totalAmount;
        document.getElementById('change').textContent = `Rp ${Math.max(0, change).toLocaleString('id-ID')}`;
    }

    // Process payment
    function processPayment() {
        if (selectedPayment === 'cash') {
            const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
            if (paid < totalAmount) {
                alert('Jumlah pembayaran kurang!');
                return;
            }
        }

        // Submit transaction
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("cashier.pos.checkout") }}';

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);

        const cartInput = document.createElement('input');
        cartInput.type = 'hidden';
        cartInput.name = 'cart';
        cartInput.value = JSON.stringify(cart);
        form.appendChild(cartInput);

        const paymentInput = document.createElement('input');
        paymentInput.type = 'hidden';
        paymentInput.name = 'payment_method';
        paymentInput.value = selectedPayment;
        form.appendChild(paymentInput);

        const totalInput = document.createElement('input');
        totalInput.type = 'hidden';
        totalInput.name = 'total';
        totalInput.value = totalAmount;
        form.appendChild(totalInput);

        const paidInput = document.createElement('input');
        paidInput.type = 'hidden';
        paidInput.name = 'paid';
        paidInput.value = selectedPayment === 'cash' ? document.getElementById('paidAmount').value : totalAmount;
        form.appendChild(paidInput);

        const discountInput = document.createElement('input');
        discountInput.type = 'hidden';
        discountInput.name = 'discount';
        discountInput.value = document.getElementById('discountInput').value;
        form.appendChild(discountInput);

        document.body.appendChild(form);
        form.submit();
    }

    // Filter category
    function filterCategory(categoryId) {
        const products = document.querySelectorAll('.product-card');
        const tabs = document.querySelectorAll('.category-tab');

        tabs.forEach(tab => {
            tab.classList.remove('active', 'bg-pink-500', 'text-white');
            tab.classList.add('bg-gray-100', 'text-gray-700');
        });
        event.target.classList.add('active', 'bg-pink-500', 'text-white');
        event.target.classList.remove('bg-gray-100', 'text-gray-700');

        // Reset search when changing category
        document.getElementById('searchInput').value = '';

        products.forEach(product => {
            if (categoryId === 'all' || product.dataset.category == categoryId) {
                product.style.display = 'block';
            } else {
                product.style.display = 'none';
            }
        });
    }

    // Search products
    function searchProducts() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const products = document.querySelectorAll('.product-card');

        products.forEach(product => {
            const productName = product.getAttribute('data-name');
            if (productName.includes(searchTerm)) {
                product.style.display = 'block';
            } else {
                product.style.display = 'none';
            }
        });
    }

    // Barcode scanner
    document.getElementById('barcodeInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const barcode = this.value.trim();
            if (!barcode) {
                return;
            }

            // Search product by barcode
            fetch(`{{ route('cashier.pos.scan') }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        barcode: barcode
                    })
                })
                .then(res => {
                    if (!res.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return res.json();
                })
                .then(data => {
                    if (data.success && data.product) {
                        addToCart(data.product);
                        this.value = '';
                        this.focus();
                    } else {
                        alert('Produk dengan barcode "' + barcode + '" tidak ditemukan!');
                        this.value = '';
                        this.focus();
                    }
                })
                .catch(error => {
                    console.error('Error scanning barcode:', error);
                    alert('Gagal mencari produk. Silakan coba lagi.');
                    this.focus();
                });
        }
    });
</script>
@endpush
@endsection