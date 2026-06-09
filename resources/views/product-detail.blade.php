@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6 overflow-x-auto pb-2">
            <a href="/" class="hover:text-red-600 transition"><i class="fas fa-home mr-1"></i> Beranda</a>
            <i class="fas fa-chevron-right text-xs text-gray-400"></i>
            <a href="#" class="hover:text-red-600 transition">Buku</a>
            <i class="fas fa-chevron-right text-xs text-gray-400"></i>
            <a href="#" class="hover:text-red-600 transition">{{ $book['category_name'] ?? 'Produk' }}</a>
            <i class="fas fa-chevron-right text-xs text-gray-400"></i>
            <span class="text-gray-800 font-medium line-clamp-1">{{ $book['title'] }}</span>
        </div>

        @if($book)
        <!-- Main Product Section -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="grid lg:grid-cols-2 gap-8 p-6 lg:p-8">
                <!-- Left Column - Gallery -->
                <div>
                    <!-- Main Image -->
                    <div class="relative bg-gradient-to-br from-gray-50 to-white rounded-2xl overflow-hidden group">
                        @if($book['cover_image'])
                            <div class="relative">
                                <img src="http://localhost:8000/uploads/{{ $book['cover_image'] }}" 
                                     alt="{{ $book['title'] }}" 
                                     class="w-full max-w-md mx-auto object-contain p-8 group-hover:scale-105 transition duration-500">
                                <!-- Zoom Badge -->
                                <div class="absolute bottom-4 right-4 bg-white/80 backdrop-blur rounded-full p-2 shadow-md opacity-0 group-hover:opacity-100 transition">
                                    <i class="fas fa-search-plus text-gray-600"></i>
                                </div>
                            </div>
                        @else
                            <div class="h-96 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-book-open text-7xl text-gray-400"></i>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <span class="bg-gradient-to-r from-red-600 to-red-700 text-white text-xs px-3 py-1.5 rounded-full shadow-lg flex items-center gap-1">
                                <i class="fas fa-crown text-xs"></i> BEST SELLER
                            </span>
                        </div>
                    </div>
                    
                    <!-- Thumbnail Gallery (Placeholder) -->
                    <div class="flex gap-3 mt-4 justify-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg border-2 border-red-500 cursor-pointer hover:scale-105 transition">
                            <img src="http://localhost:8000/uploads/{{ $book['cover_image'] }}" alt="" class="w-full h-full object-cover rounded-lg">
                        </div>
                        <div class="w-16 h-16 bg-gray-100 rounded-lg border border-gray-200 cursor-pointer hover:border-red-500 transition">
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">+3</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Info -->
                <div>
                    <!-- Badges -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full">Best Seller</span>
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full">Original</span>
                        <span class="bg-purple-100 text-purple-700 text-xs px-3 py-1 rounded-full">Garansi Resmi</span>
                    </div>
                    
                    <!-- Title -->
                    <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-2 leading-tight">{{ $book['title'] }}</h1>
                    
                    <!-- Author -->
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-gray-500 text-sm">oleh</span>
                        <a href="#" class="text-red-600 font-semibold hover:underline">Masashi Kishimoto</a>
                        <span class="text-gray-400 text-sm">(Penulis)</span>
                    </div>
                    
                    <!-- Rating Section -->
                    <div class="flex items-center flex-wrap gap-4 mb-5 pb-4 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="flex text-yellow-400 text-sm">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                            </div>
                            <span class="text-gray-700 font-semibold">4.8/5</span>
                            <span class="text-gray-400 text-sm">(1.234 ulasan)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-shopping-bag text-gray-400"></i>
                            <span class="text-gray-600 text-sm">1,245+ terjual</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-eye text-gray-400"></i>
                            <span class="text-gray-600 text-sm">2.3k dilihat hari ini</span>
                        </div>
                    </div>

                    <!-- Price Section -->
                    <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl p-5 mb-5">
                        <div class="flex items-baseline flex-wrap gap-3">
                            <span class="text-4xl font-bold text-red-600">Rp {{ number_format($book['price'], 0, ',', '.') }}</span>
                            <span class="text-gray-400 line-through text-lg">Rp {{ number_format($book['price'] * 1.7, 0, ',', '.') }}</span>
                            <span class="bg-red-100 text-red-700 text-sm px-3 py-1 rounded-full font-semibold">Diskon 30%</span>
                        </div>
                        <div class="flex items-center gap-3 mt-3">
                            <span class="text-green-600 text-sm flex items-center gap-1"><i class="fas fa-truck"></i> Bebas Ongkir</span>
                            <span class="text-gray-300">|</span>
                            <span class="text-blue-600 text-sm flex items-center gap-1"><i class="fas fa-credit-card"></i> Cicilan 0%</span>
                            <span class="text-gray-300">|</span>
                            <span class="text-purple-600 text-sm flex items-center gap-1"><i class="fas fa-gift"></i> Voucher 10K</span>
                        </div>
                    </div>

                    <!-- Stock Info -->
                    <div class="flex items-center justify-between mb-5 p-3 bg-gray-50 rounded-xl">
                        <div class="flex items-center gap-2">
                            @if($book['stock'] > 0)
                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-green-700 text-sm font-medium">Stok Tersedia ({{ $book['stock'] }} buah)</span>
                            @else
                                <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                <span class="text-red-600 text-sm font-medium">Stok Habis</span>
                            @endif
                        </div>
                        <div class="text-gray-400 text-xs">
                            <i class="fas fa-shield-alt mr-1"></i> Keaslian barang dijamin
                        </div>
                    </div>

                    <!-- Quantity Selector -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah</label>
                        <div class="flex items-center gap-3">
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                <button type="button" id="decrementQty" class="w-10 h-10 bg-gray-50 hover:bg-gray-100 transition flex items-center justify-center text-gray-600">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <input type="number" id="quantity" value="1" min="1" max="{{ $book['stock'] }}" class="w-16 h-10 text-center border-x border-gray-200 focus:outline-none">
                                <button type="button" id="incrementQty" class="w-10 h-10 bg-gray-50 hover:bg-gray-100 transition flex items-center justify-center text-gray-600">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                            <span class="text-gray-400 text-xs">Tersedia {{ $book['stock'] }} buah</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 mb-6">
                        <button id="buyNowBtn" class="flex-1 bg-gradient-to-r from-red-600 to-red-700 text-white py-3.5 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 transition shadow-lg hover:shadow-xl flex items-center justify-center gap-2 transform hover:scale-[1.02]">
                            <i class="fas fa-bolt"></i> Beli Sekarang
                        </button>
                        <button id="addToCartBtn" class="flex-1 border-2 border-red-600 text-red-600 py-3.5 rounded-xl font-semibold hover:bg-red-50 transition flex items-center justify-center gap-2">
                            <i class="fas fa-shopping-cart"></i> + Keranjang
                        </button>
                        <button onclick="addToWishlist({{ $book['id'] }})" class="w-12 h-12 border border-gray-300 text-gray-500 rounded-xl hover:border-red-600 hover:text-red-600 transition flex items-center justify-center">
                            <i class="far fa-heart text-xl"></i>
                        </button>
                    </div>
                    
                    <!-- Delivery Info -->
                    <div class="bg-gray-50 rounded-xl p-4 mb-5">
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-truck text-red-500 w-5"></i>
                                <div>
                                    <p class="font-semibold text-gray-800">Pengiriman</p>
                                    <p class="text-xs text-gray-500">Estimasi 2-3 hari</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-store text-red-500 w-5"></i>
                                <div>
                                    <p class="font-semibold text-gray-800">Ambil di Toko</p>
                                    <p class="text-xs text-gray-500">Tersedia di 5 cabang</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-undo-alt text-red-500 w-5"></i>
                                <div>
                                    <p class="font-semibold text-gray-800">Pengembalian</p>
                                    <p class="text-xs text-gray-500">14 hari garansi</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-shield-alt text-red-500 w-5"></i>
                                <div>
                                    <p class="font-semibold text-gray-800">Keamanan</p>
                                    <p class="text-xs text-gray-500">Pembayaran aman</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Details Tabs -->
        <div class="bg-white rounded-2xl shadow-xl mt-8 overflow-hidden">
            <div class="border-b border-gray-200">
                <div class="flex overflow-x-auto">
                    <button class="tab-btn active px-6 py-4 text-sm font-semibold text-red-600 border-b-2 border-red-600">Deskripsi Produk</button>
                    <button class="tab-btn px-6 py-4 text-sm font-semibold text-gray-600 hover:text-red-600 transition">Detail Buku</button>
                    <button class="tab-btn px-6 py-4 text-sm font-semibold text-gray-600 hover:text-red-600 transition">Ulasan (234)</button>
                    <button class="tab-btn px-6 py-4 text-sm font-semibold text-gray-600 hover:text-red-600 transition">Garansi & Pengiriman</button>
                </div>
            </div>
            
            <div class="tab-content active p-6">
                <div class="prose max-w-none">
                    <h3 class="font-bold text-lg mb-3">Sinopsis</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">{{ $book['description'] ?? 'Tidak ada deskripsi untuk produk ini.' }}</p>
                    <h3 class="font-bold text-lg mb-3 mt-5">Informasi Tambahan</h3>
                    <ul class="list-disc list-inside text-gray-600 space-y-1">
                        <li>Edisi: Cetakan pertama, 2024</li>
                        <li>Cover: Soft Cover</li>
                        <li>Kertas: Book Paper</li>
                        <li>ISBN: {{ $book['isbn'] ?? '-' }}</li>
                    </ul>
                </div>
            </div>
            
            <div class="tab-content hidden p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-gray-800 mb-3">Spesifikasi Buku</h3>
                        <table class="w-full text-sm">
                            <tr class="border-b">
                                <td class="py-2 text-gray-500 w-1/3">ISBN</td>
                                <td class="py-2 text-gray-800">{{ $book['isbn'] ?? '-' }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-500">Kategori</td>
                                <td class="py-2 text-gray-800">{{ $book['category_name'] ?? 'Umum' }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-500">Penerbit</td>
                                <td class="py-2 text-gray-800">{{ $book['publisher_name'] ?? 'Gramedia' }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-500">Bahasa</td>
                                <td class="py-2 text-gray-800">Indonesia</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-500">Jumlah Halaman</td>
                                <td class="py-2 text-gray-800">370 halaman</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-500">Berat</td>
                                <td class="py-2 text-gray-800">0.43 kg</td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2 text-gray-500">Dimensi</td>
                                <td class="py-2 text-gray-800">18 x 13 cm</td>
                            </tr>
                            <tr>
                                <td class="py-2 text-gray-500">Tanggal Terbit</td>
                                <td class="py-2 text-gray-800">22 April 2025</td>
                            </tr>
                        </table>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <h3 class="font-bold text-gray-800 mb-3">Keunggulan Produk</h3>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-start gap-2"><i class="fas fa-check-circle text-green-500 mt-0.5"></i> Buku original 100%</li>
                            <li class="flex items-start gap-2"><i class="fas fa-check-circle text-green-500 mt-0.5"></i> Kemasan aman dan rapi</li>
                            <li class="flex items-start gap-2"><i class="fas fa-check-circle text-green-500 mt-0.5"></i> Free bubble wrap</li>
                            <li class="flex items-start gap-2"><i class="fas fa-check-circle text-green-500 mt-0.5"></i> Garansi uang kembali</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="tab-content hidden p-6 text-center py-12">
                <i class="fas fa-star text-5xl text-yellow-400 mb-3"></i>
                <p class="text-gray-500">Belum ada ulasan untuk produk ini</p>
                <p class="text-sm text-gray-400 mt-1">Jadilah yang pertama memberikan ulasan!</p>
                <button class="mt-4 bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">Tulis Ulasan</button>
            </div>
            
            <div class="tab-content hidden p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-gray-800 mb-3">Kebijakan Pengiriman</h3>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><i class="fas fa-check text-green-500 w-5"></i> Pengiriman ke seluruh Indonesia</li>
                            <li><i class="fas fa-check text-green-500 w-5"></i> Estimasi 2-5 hari kerja</li>
                            <li><i class="fas fa-check text-green-500 w-5"></i> Gratis ongkir minimal Rp150.000</li>
                            <li><i class="fas fa-check text-green-500 w-5"></i> Lacak pesanan real-time</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 mb-3">Kebijakan Pengembalian</h3>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><i class="fas fa-check text-green-500 w-5"></i> Garansi 14 hari</li>
                            <li><i class="fas fa-check text-green-500 w-5"></i> Barang rusak bisa dikembalikan</li>
                            <li><i class="fas fa-check text-green-500 w-5"></i> Proses refund cepat</li>
                            <li><i class="fas fa-check text-green-500 w-5"></i> CS siap membantu 24/7</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekomendasi Buku Lain -->
        <div class="mt-12">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Rekomendasi untuk Anda</h3>
                    <p class="text-gray-500 text-sm mt-1">Produk yang mungkin Anda suka</p>
                </div>
                <a href="#" class="text-red-600 hover:text-red-700 text-sm font-medium">Lihat Semua →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="h-48 bg-gray-100 flex items-center justify-center">
                        <i class="fas fa-book text-3xl text-gray-400"></i>
                    </div>
                    <div class="p-3">
                        <p class="text-xs text-gray-500 mb-1">Rekomendasi</p>
                        <p class="font-semibold text-sm text-gray-800">Coming Soon</p>
                        <p class="text-red-600 font-bold text-sm mt-1">-</p>
                    </div>
                </div>
            </div>
        </div>
        
        @else
        <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-5">
                <i class="fas fa-book-open text-4xl text-gray-400"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">Buku Tidak Ditemukan</h2>
            <p class="text-gray-500 mb-6">Maaf, buku yang Anda cari tidak tersedia.</p>
            <a href="/" class="inline-block bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition">
                <i class="fas fa-home mr-2"></i> Kembali ke Beranda
            </a>
        </div>
        @endif
    </div>
</div>

<script>
// Quantity Selector
const decrementBtn = document.getElementById('decrementQty');
const incrementBtn = document.getElementById('incrementQty');
const quantityInput = document.getElementById('quantity');
const maxStock = {{ $book['stock'] ?? 0 }};

if (decrementBtn && incrementBtn && quantityInput) {
    decrementBtn.addEventListener('click', () => {
        let val = parseInt(quantityInput.value);
        if (val > 1) {
            quantityInput.value = val - 1;
        }
    });
    
    incrementBtn.addEventListener('click', () => {
        let val = parseInt(quantityInput.value);
        if (val < maxStock) {
            quantityInput.value = val + 1;
        } else {
            showNotification('Stok tersedia ' + maxStock + ' buah', 'warning');
        }
    });
    
    quantityInput.addEventListener('change', () => {
        let val = parseInt(quantityInput.value);
        if (isNaN(val) || val < 1) val = 1;
        if (val > maxStock) {
            val = maxStock;
            showNotification('Stok tersedia ' + maxStock + ' buah', 'warning');
        }
        quantityInput.value = val;
    });
}

// Add to Cart with quantity
document.getElementById('addToCartBtn')?.addEventListener('click', async () => {
    const quantity = parseInt(quantityInput?.value || 1);
    const isLoggedIn = {{ session('user') ? 'true' : 'false' }};
    
    if (!isLoggedIn) {
        showNotification('Silakan login terlebih dahulu', 'error');
        setTimeout(() => window.location.href = '/login', 1500);
        return;
    }
    
    try {
        const response = await axios.post('/cart/add', {
            book_id: {{ $book['id'] }},
            quantity: quantity
        });
        
        if (response.data.success) {
            showNotification(response.data.message, 'success');
            updateCartCount(response.data.cartCount);
        }
    } catch (error) {
        showNotification('Gagal menambahkan ke keranjang', 'error');
    }
});

// Buy Now
document.getElementById('buyNowBtn')?.addEventListener('click', async () => {
    const quantity = parseInt(quantityInput?.value || 1);
    const isLoggedIn = {{ session('user') ? 'true' : 'false' }};
    
    if (!isLoggedIn) {
        showNotification('Silakan login terlebih dahulu', 'error');
        setTimeout(() => window.location.href = '/login', 1500);
        return;
    }
    
    try {
        const response = await axios.post('/cart/add', {
            book_id: {{ $book['id'] }},
            quantity: quantity
        });
        
        if (response.data.success) {
            window.location.href = '/checkout';
        }
    } catch (error) {
        showNotification('Gagal menambahkan ke keranjang', 'error');
    }
});

// Tab functionality
const tabs = document.querySelectorAll('.tab-btn');
const contents = document.querySelectorAll('.tab-content');

tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => {
            t.classList.remove('active', 'text-red-600', 'border-b-2', 'border-red-600');
            t.classList.add('text-gray-600');
        });
        tab.classList.add('active', 'text-red-600', 'border-b-2', 'border-red-600');
        tab.classList.remove('text-gray-600');
        
        contents.forEach(content => content.classList.add('hidden'));
        if (contents[index]) contents[index].classList.remove('hidden');
    });
});

function addToWishlist(bookId) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    if (!wishlist.includes(bookId)) {
        wishlist.push(bookId);
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        showNotification('Berhasil ditambahkan ke wishlist!', 'success');
    } else {
        showNotification('Buku sudah ada di wishlist', 'warning');
    }
}
</script>
@endsection