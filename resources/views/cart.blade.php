<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja | BOOKSHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap');
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f8f9fa;
        }
        
        .cart-item {
            transition: all 0.25s ease;
        }
        
        .cart-item:hover {
            background-color: #fef2f2;
        }
        
        .quantity-input::-webkit-inner-spin-button,
        .quantity-input::-webkit-outer-spin-button {
            opacity: 1;
        }
        
        .summary-card {
            background: linear-gradient(135deg, #fff 0%, #fef9f9 100%);
        }
        
        .progress-step {
            transition: all 0.3s ease;
        }
        
        .voucher-input:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.4s ease-out;
        }
    </style>
</head>
<body>

<!-- Header -->
<nav class="bg-white shadow-md sticky top-0 z-50 backdrop-blur-md bg-white/95">
    <div class="container mx-auto px-4 max-w-7xl">
        <div class="flex justify-between items-center py-4">
            <a href="/" class="flex items-center gap-2 group">
                <div class="w-8 h-8 bg-gradient-to-br from-red-600 to-red-700 rounded-lg flex items-center justify-center shadow-md group-hover:scale-105 transition">
                    <i class="fas fa-book-open text-white text-sm"></i>
                </div>
                <span class="text-2xl font-bold tracking-tight">
                    <span class="text-red-600">BOOK</span><span class="text-gray-800">SHOP</span>
                </span>
            </a>
            <div class="flex items-center space-x-6">
                <a href="/" class="text-gray-600 hover:text-red-600 transition">Beranda</a>
                <a href="/#books" class="text-gray-600 hover:text-red-600 transition">Buku</a>
                <a href="/cart" class="relative text-gray-600 hover:text-red-600 transition">
                    <i class="fas fa-shopping-bag text-xl"></i>
                    @if(isset($cartCount) && $cartCount > 0)
                        <span class="absolute -top-2 -right-3 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[18px] text-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
                @if(isset($user) && $user)
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-gray-600 hover:text-red-600 transition">
                            <div class="w-7 h-7 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                {{ substr($user['name'], 0, 1) }}
                            </div>
                            <span class="text-sm font-medium">{{ $user['name'] }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                    </div>
                @else
                    <a href="/login" class="text-gray-600 hover:text-red-600 transition">Login</a>
                    <a href="/register" class="bg-red-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-red-700 transition">Daftar</a>
                @endif
            </div>
        </div>
    </div>
</nav>

<!-- Progress Checkout -->
<div class="bg-white border-b border-gray-100">
    <div class="container mx-auto px-4 max-w-7xl">
        <div class="flex items-center justify-center py-4 gap-8 text-sm">
            <div class="flex items-center gap-2 text-red-600 font-semibold">
                <div class="w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center text-xs">1</div>
                <span>Keranjang</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs ml-2"></i>
            </div>
            <div class="flex items-center gap-2 text-gray-400">
                <div class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center text-xs">2</div>
                <span>Checkout</span>
                <i class="fas fa-chevron-right text-gray-300 text-xs ml-2"></i>
            </div>
            <div class="flex items-center gap-2 text-gray-400">
                <div class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center text-xs">3</div>
                <span>Selesai</span>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Keranjang Belanja</h1>
            <p class="text-gray-500 text-sm mt-1">Review pesanan Anda sebelum checkout</p>
        </div>
        <a href="/#books" class="group flex items-center gap-2 text-red-600 hover:text-red-700 text-sm font-medium transition">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
            <span>Lanjutkan Belanja</span>
        </a>
    </div>

    @if(empty($cart) || count($cart) == 0)
        <!-- Empty Cart Premium -->
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <div class="mb-6">
                <div class="w-32 h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto">
                    <i class="fas fa-shopping-bag text-5xl text-gray-400"></i>
                </div>
            </div>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">Keranjang Belanja Kosong</h2>
            <p class="text-gray-400 mb-8 max-w-md mx-auto">Sepertinya Anda belum menambahkan buku apapun ke keranjang.</p>
            <a href="/#books" class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600 to-red-700 text-white px-8 py-3 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 transition shadow-lg hover:shadow-xl">
                <i class="fas fa-shopping-cart"></i>
                <span>Mulai Belanja</span>
            </a>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <!-- Cart Header -->
                <div class="bg-white rounded-t-2xl shadow-sm border-b border-gray-100 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <input type="checkbox" id="selectAll" class="w-4 h-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                            <label for="selectAll" class="text-sm text-gray-600">Pilih Semua</label>
                        </div>
                        <p class="text-sm text-gray-500">{{ count($cart) }} item</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-b-2xl shadow-sm overflow-hidden">
                    @foreach($cart as $item)
                    <div class="cart-item border-b border-gray-100 p-5 transition fade-in" data-item-id="{{ $item['id'] }}">
                        <div class="flex flex-col md:flex-row gap-4">
                            <!-- Checkbox -->
                            <div class="flex items-start">
                                <input type="checkbox" class="item-checkbox w-4 h-4 rounded border-gray-300 text-red-600 focus:ring-red-500 mt-1" data-price="{{ $item['price'] }}" data-id="{{ $item['id'] }}">
                            </div>
                            
                            <!-- Product Image -->
                            <div class="w-24 h-32 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                @if(isset($item['cover_image']) && $item['cover_image'])
                                    <img src="http://localhost:8000/uploads/{{ $item['cover_image'] }}" alt="{{ $item['title'] }}" class="h-full object-contain p-2">
                                @else
                                    <i class="fas fa-book text-3xl text-gray-400"></i>
                                @endif
                            </div>
                            
                            <!-- Product Info -->
                            <div class="flex-1">
                                <div class="flex flex-col md:flex-row md:justify-between gap-3">
                                    <div>
                                        <a href="/product/{{ $item['id'] }}" class="hover:text-red-600 transition">
                                            <h3 class="font-semibold text-gray-800 text-base mb-1">{{ $item['title'] }}</h3>
                                        </a>
                                        <p class="text-gray-400 text-xs mb-2">Buku Fisik | Original</p>
                                        <div class="flex items-center gap-2">
                                            <div class="flex text-yellow-400 text-xs">
                                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                            </div>
                                            <span class="text-gray-400 text-xs">(4.8)</span>
                                            <span class="text-gray-300 text-xs">|</span>
                                            <span class="text-green-600 text-xs"><i class="fas fa-check-circle"></i> In Stock</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-red-600 font-bold text-xl">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                        <p class="text-gray-400 text-xs line-through">Rp {{ number_format($item['price'] * 1.2, 0, ',', '.') }}</p>
                                        <span class="inline-block mt-1 bg-green-100 text-green-700 text-[10px] px-2 py-0.5 rounded-full">Diskon 20%</span>
                                    </div>
                                </div>
                                
                                <!-- Quantity & Actions -->
                                <div class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-3 border-t border-gray-100">
                                    <div class="flex items-center gap-3">
                                        <span class="text-sm text-gray-600">Jumlah:</span>
                                        <form action="/cart/update/{{ $item['id'] }}" method="POST" class="flex items-center gap-2" data-ajax-update>
                                            @csrf
                                            @method('PUT')
                                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                                <button type="button" onclick="decrementQty(this, {{ $item['price'] }})" class="px-3 py-1.5 text-gray-600 hover:bg-gray-100 transition">
                                                    <i class="fas fa-minus text-xs"></i>
                                                </button>
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99" 
                                                       class="quantity-input w-14 text-center py-1.5 border-x border-gray-300 focus:outline-none text-sm">
                                                <button type="button" onclick="incrementQty(this, {{ $item['price'] }})" class="px-3 py-1.5 text-gray-600 hover:bg-gray-100 transition">
                                                    <i class="fas fa-plus text-xs"></i>
                                                </button>
                                            </div>
                                            <button type="submit" class="text-blue-600 text-xs hover:text-blue-700 font-medium transition">
                                                Update
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <div class="flex items-center gap-3">
                                        <form action="/cart/remove/{{ $item['id'] }}" method="POST" class="inline" data-ajax-remove>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-600 text-sm transition flex items-center gap-1">
                                                <i class="fas fa-trash-alt"></i>
                                                <span class="text-xs">Hapus</span>
                                            </button>
                                        </form>
                                        <button onclick="moveToWishlist({{ $item['id'] }})" class="text-gray-400 hover:text-yellow-600 text-sm transition flex items-center gap-1">
                                            <i class="far fa-heart"></i>
                                            <span class="text-xs">Simpan</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Recommended Section -->
                <div class="mt-8">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="font-semibold text-gray-800">Rekomendasi untuk Anda</h4>
                        <a href="/#books" class="text-xs text-red-600 hover:text-red-700">Lihat Semua →</a>
                    </div>
                    <div class="flex gap-4 overflow-x-auto pb-2">
                        <div class="flex-shrink-0 w-32 bg-white rounded-xl shadow-sm p-3 text-center">
                            <i class="fas fa-book text-2xl text-gray-300 mb-2"></i>
                            <p class="text-xs font-semibold">Coming Soon</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="summary-card rounded-2xl shadow-lg p-6 sticky top-24 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-3 border-b border-gray-200 flex items-center gap-2">
                        <i class="fas fa-receipt text-red-500"></i>
                        Ringkasan Belanja
                    </h3>
                    
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal ({{ count($cart) }} item)</span>
                            <span id="subtotal" class="font-medium">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Biaya Pengiriman</span>
                            <span class="text-green-600"><i class="fas fa-check-circle text-xs mr-1"></i> Gratis</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Diskon Voucher</span>
                            <span class="text-red-600" id="discountAmount">- Rp 0</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Poin yang digunakan</span>
                            <span class="text-gray-400">0 poin</span>
                        </div>
                        <div class="border-t border-dashed border-gray-200 pt-3 mt-3">
                            <div class="flex justify-between font-bold text-gray-800 text-lg">
                                <span>Total</span>
                                <span class="text-red-600 text-xl" id="grandTotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">*Belum termasuk pajak</p>
                        </div>
                    </div>
                    
                    <!-- Voucher Input -->
                    <div class="mb-4">
                        <div class="flex gap-2">
                            <input type="text" id="voucherCode" placeholder="Masukkan kode voucher" 
                                   class="voucher-input flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-red-500 transition">
                            <button id="applyVoucher" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-600 transition">
                                Terapkan
                            </button>
                        </div>
                        <div class="mt-2">
                            <span class="text-[10px] text-gray-400">Kode: GRATIS10 (diskon 10%) | NEW20 (diskon 20%)</span>
                        </div>
                    </div>
                    
                    <a href="/checkout" 
                       class="block w-full bg-gradient-to-r from-red-600 to-red-700 text-white text-center py-3 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 transition transform hover:scale-[1.02] mb-3 shadow-md">
                        <i class="fas fa-credit-card mr-2"></i> Proses Checkout
                    </a>
                    
                    <div class="flex items-center justify-center gap-4 text-xs text-gray-500 pt-3 border-t border-gray-100">
                        <span><i class="fas fa-lock mr-1 text-green-500"></i> Pembayaran Aman</span>
                        <span><i class="fas fa-truck mr-1 text-green-500"></i> Garansi Pengiriman</span>
                        <span><i class="fas fa-undo-alt mr-1 text-green-500"></i> 14 Hari Return</span>
                    </div>
                </div>
                
                <!-- Payment Methods -->
                <div class="bg-white rounded-2xl shadow-md p-5 mt-6 border border-gray-100">
                    <h4 class="font-semibold text-gray-800 mb-3 text-sm flex items-center gap-2">
                        <i class="fas fa-credit-card text-red-500"></i>
                        Metode Pembayaran
                    </h4>
                    <div class="flex flex-wrap gap-3">
                        <i class="fab fa-cc-visa text-2xl text-gray-500 hover:text-blue-600 transition"></i>
                        <i class="fab fa-cc-mastercard text-2xl text-gray-500 hover:text-orange-600 transition"></i>
                        <i class="fab fa-cc-amex text-2xl text-gray-500 hover:text-blue-600 transition"></i>
                        <i class="fab fa-paypal text-2xl text-gray-500 hover:text-blue-600 transition"></i>
                        <i class="fas fa-university text-2xl text-gray-500 hover:text-red-600 transition"></i>
                        <i class="fab fa-google-pay text-2xl text-gray-500 hover:text-black transition"></i>
                    </div>
                    <p class="text-xs text-gray-400 mt-3">Transfer Bank | QRIS | COD | Cicilan 0%</p>
                </div>
                
                <!-- Trust Badges -->
                <div class="bg-white rounded-2xl shadow-md p-4 mt-6 border border-gray-100 text-center">
                    <div class="flex justify-center gap-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Verified_by_Visa_logo.svg/1200px-Verified_by_Visa_logo.svg.png" alt="Visa" class="h-6 opacity-60">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/MasterCard_Logo.svg/1200px-MasterCard_Logo.svg.png" alt="Mastercard" class="h-6 opacity-60">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Google_Pay_Logo.svg/1200px-Google_Pay_Logo.svg.png" alt="Google Pay" class="h-6 opacity-60">
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Footer -->
<footer class="bg-gray-900 text-white mt-12 py-8">
    <div class="container mx-auto px-4 max-w-7xl text-center text-sm text-gray-400">
        <p>&copy; 2024 BOOKSHOP - Premium Bookstore. All rights reserved.</p>
    </div>
</footer>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (csrfToken) axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
    
    function showNotification(msg, type = 'success') {
        const colors = { success: 'bg-green-500', error: 'bg-red-500', warning: 'bg-yellow-500' };
        const div = document.createElement('div');
        div.className = `fixed top-20 right-4 z-50 px-4 py-2.5 rounded-lg text-white text-sm ${colors[type]} shadow-lg`;
        div.innerHTML = msg;
        document.body.appendChild(div);
        setTimeout(() => div.remove(), 2500);
    }
    
    function updateCartCount(count) {
        const cartBadge = document.querySelector('a[href="/cart"] .absolute');
        if (cartBadge) {
            if (count > 0) cartBadge.textContent = count;
            else cartBadge.remove();
        } else if (count > 0) {
            const cartLink = document.querySelector('a[href="/cart"]');
            const badge = document.createElement('span');
            badge.className = 'absolute -top-2 -right-3 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[18px] text-center';
            badge.textContent = count;
            cartLink.appendChild(badge);
        }
    }
    
    function decrementQty(btn, price) {
        let input = btn.parentElement.querySelector('input[name="quantity"]');
        let val = parseInt(input.value);
        if (val > 1) {
            input.value = val - 1;
            updateCartItemTotal(btn, price);
        }
    }
    
    function incrementQty(btn, price) {
        let input = btn.parentElement.querySelector('input[name="quantity"]');
        let val = parseInt(input.value);
        if (val < 99) {
            input.value = val + 1;
            updateCartItemTotal(btn, price);
        }
    }
    
    function updateCartItemTotal(btn, price) {
        const input = btn.parentElement.querySelector('input[name="quantity"]');
        const quantity = parseInt(input.value);
        const subtotalElement = btn.closest('.cart-item')?.querySelector('.text-right .text-red-600');
        if (subtotalElement && subtotalElement) {
            const newSubtotal = price * quantity;
            subtotalElement.textContent = `Rp ${new Intl.NumberFormat('id-ID').format(newSubtotal)}`;
        }
        updateSummaryTotal();
    }
    
    function updateSummaryTotal() {
        let subtotal = 0;
        document.querySelectorAll('.cart-item').forEach(item => {
            const priceElement = item.querySelector('.text-right .text-red-600');
            if (priceElement) {
                const price = parseInt(priceElement.textContent.replace(/[^0-9]/g, '')) || 0;
                subtotal += price;
            }
        });
        document.getElementById('subtotal').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}`;
        document.getElementById('grandTotal').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}`;
    }
    
    document.getElementById('applyVoucher')?.addEventListener('click', () => {
        const voucherCode = document.getElementById('voucherCode').value;
        let discount = 0;
        if (voucherCode === 'GRATIS10') discount = 0.1;
        else if (voucherCode === 'NEW20') discount = 0.2;
        
        if (discount > 0) {
            const subtotalText = document.getElementById('subtotal').textContent;
            const subtotal = parseInt(subtotalText.replace(/[^0-9]/g, '')) || 0;
            const discountAmount = subtotal * discount;
            document.getElementById('discountAmount').textContent = `- Rp ${new Intl.NumberFormat('id-ID').format(discountAmount)}`;
            const newTotal = subtotal - discountAmount;
            document.getElementById('grandTotal').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(newTotal)}`;
            showNotification(`Voucher ${voucherCode} berhasil diterapkan!`, 'success');
        } else {
            showNotification('Kode voucher tidak valid', 'error');
        }
    });
    
    async function moveToWishlist(bookId) {
        let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        if (!wishlist.includes(bookId)) {
            wishlist.push(bookId);
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
            showNotification('Buku dipindahkan ke wishlist', 'success');
        }
    }
</script>

</body>
</html>