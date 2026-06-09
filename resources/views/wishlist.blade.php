@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-heart text-red-500 text-2xl"></i>
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Wishlist</h1>
                    </div>
                    <p class="text-gray-500">Buku-buku favorit yang Anda simpan</p>
                </div>
                <div class="flex gap-3">
                    <button id="moveAllToCart" class="bg-gray-100 text-gray-700 px-5 py-2.5 rounded-xl hover:bg-gray-200 transition font-medium text-sm">
                        <i class="fas fa-arrow-right mr-2"></i> Pindahkan Semua ke Keranjang
                    </button>
                    <button id="clearAllWishlist" class="border border-red-300 text-red-600 px-5 py-2.5 rounded-xl hover:bg-red-50 transition font-medium text-sm">
                        <i class="fas fa-trash-alt mr-2"></i> Kosongkan
                    </button>
                </div>
            </div>
        </div>

        <!-- Wishlist Container -->
        <div id="wishlist-container">
            <div class="text-center py-16">
                <div class="inline-block animate-spin rounded-full h-10 w-10 border-b-2 border-red-600"></div>
                <p class="text-gray-500 mt-3">Memuat wishlist...</p>
            </div>
        </div>
    </div>
</div>

<script>
// Ambil data buku dari API
async function fetchBooks() {
    try {
        const response = await axios.get('/api/books');
        if (response.data.success) {
            return response.data.data;
        }
        return [];
    } catch (error) {
        console.error('Error fetching books:', error);
        return [];
    }
}

// Render wishlist
async function renderWishlist() {
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    const container = document.getElementById('wishlist-container');
    
    if (wishlist.length === 0) {
        container.innerHTML = `
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-28 h-28 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-heart text-4xl text-gray-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-700 mb-3">Wishlist Masih Kosong</h2>
                <p class="text-gray-400 mb-8 max-w-md mx-auto">Simpan buku favorit Anda di sini untuk dibeli nanti.</p>
                <a href="/#books" class="inline-flex items-center gap-2 bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition shadow-md">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Mulai Belanja</span>
                </a>
            </div>
        `;
        return;
    }
    
    // Ambil data semua buku
    const allBooks = await fetchBooks();
    const wishlistBooks = allBooks.filter(book => wishlist.includes(book.id));
    
    if (wishlistBooks.length === 0) {
        container.innerHTML = `
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-28 h-28 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-heart-broken text-4xl text-gray-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-700 mb-3">Wishlist Kosong</h2>
                <p class="text-gray-400 mb-8">Beberapa buku mungkin sudah tidak tersedia</p>
                <a href="/#books" class="inline-flex items-center gap-2 bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition shadow-md">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Jelajahi Buku</span>
                </a>
            </div>
        `;
        return;
    }
    
    // Hitung total harga
    const totalPrice = wishlistBooks.reduce((sum, book) => sum + book.price, 0);
    
    // Tampilkan grid buku dengan header info
    container.innerHTML = `
        <div class="mb-6 flex justify-between items-center bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500">${wishlistBooks.length} item</span>
                <span class="w-px h-4 bg-gray-300"></span>
                <span class="text-sm text-gray-500">Total: <span class="font-bold text-red-600">Rp ${new Intl.NumberFormat('id-ID').format(totalPrice)}</span></span>
            </div>
            <div class="text-xs text-gray-400">
                <i class="fas fa-info-circle mr-1"></i> Harga dapat berubah sewaktu-waktu
            </div>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            ${wishlistBooks.map(book => `
                <div class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <a href="/product/${book.id}">
                        <div class="relative bg-gradient-to-br from-gray-50 to-white h-64 flex items-center justify-center p-4">
                            ${book.cover_image ? 
                                `<img src="http://localhost:8000/uploads/${book.cover_image}" alt="${book.title}" class="h-full object-contain group-hover:scale-105 transition duration-300">` :
                                `<div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-book-open text-3xl text-gray-400"></i>
                                </div>`
                            }
                            <!-- Hover Overlay -->
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                <button onclick="addToCartFromWishlist(${book.id})" class="bg-white text-gray-800 px-3 py-2 rounded-lg text-xs font-semibold hover:bg-red-600 hover:text-white transition">
                                    <i class="fas fa-cart-plus mr-1"></i> Keranjang
                                </button>
                                <button onclick="removeFromWishlist(${book.id})" class="bg-white text-red-600 px-3 py-2 rounded-lg text-xs font-semibold hover:bg-red-600 hover:text-white transition">
                                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                                </button>
                            </div>
                            <!-- Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="bg-red-500 text-white text-[10px] px-2 py-1 rounded-full flex items-center gap-1 shadow-md">
                                    <i class="fas fa-heart text-[8px]"></i> Wishlist
                                </span>
                            </div>
                            ${book.stock < 5 && book.stock > 0 ? 
                                `<div class="absolute top-3 right-3 bg-yellow-500 text-white text-[10px] px-2 py-1 rounded-full shadow-md">
                                    Stok Terbatas
                                </div>` : ''
                            }
                        </div>
                        <div class="p-3">
                            <p class="text-[10px] text-gray-400 mb-1">${book.category_name || 'Umum'}</p>
                            <h3 class="font-semibold text-gray-800 text-sm mb-1 line-clamp-2 leading-tight">${book.title}</h3>
                            <div class="flex items-center gap-1 mb-2">
                                <div class="flex text-[10px] text-yellow-400">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                </div>
                                <span class="text-[10px] text-gray-400">(4.8)</span>
                            </div>
                            <div class="flex items-center justify-between mt-2">
                                <p class="text-red-600 font-bold text-base">Rp ${new Intl.NumberFormat('id-ID').format(book.price)}</p>
                                <p class="text-gray-400 text-xs line-through">Rp ${new Intl.NumberFormat('id-ID').format(Math.round(book.price * 1.2))}</p>
                            </div>
                            <p class="text-gray-400 text-[10px] mt-1 flex items-center gap-1">
                                <i class="fas fa-box"></i> Stok: ${book.stock} tersisa
                            </p>
                        </div>
                    </a>
                    <div class="px-3 pb-3">
                        <button onclick="addToCartFromWishlist(${book.id})" class="w-full bg-gray-900 text-white py-2 rounded-lg text-xs font-medium hover:bg-red-600 transition flex items-center justify-center gap-2">
                            <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            `).join('')}
        </div>
    `;
}

// Tambah ke keranjang dari wishlist
async function addToCartFromWishlist(bookId) {
    const isLoggedIn = {{ session('user') ? 'true' : 'false' }};
    
    if (!isLoggedIn) {
        showNotification('Silakan login terlebih dahulu', 'error');
        setTimeout(() => window.location.href = '/login', 1500);
        return;
    }
    
    try {
        const response = await axios.post('/cart/add', { book_id: bookId, quantity: 1 });
        if (response.data.success) {
            showNotification('Buku ditambahkan ke keranjang', 'success');
            updateCartCount(response.data.cartCount);
        }
    } catch (error) {
        showNotification('Gagal menambahkan ke keranjang', 'error');
    }
}

// Hapus dari wishlist
function removeFromWishlist(bookId) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    wishlist = wishlist.filter(id => id !== bookId);
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    showNotification('Dihapus dari wishlist', 'success');
    renderWishlist();
}

// Pindahkan semua ke keranjang
document.getElementById('moveAllToCart')?.addEventListener('click', async () => {
    const isLoggedIn = {{ session('user') ? 'true' : 'false' }};
    if (!isLoggedIn) {
        showNotification('Silakan login terlebih dahulu', 'error');
        setTimeout(() => window.location.href = '/login', 1500);
        return;
    }
    
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    if (wishlist.length === 0) {
        showNotification('Wishlist kosong', 'warning');
        return;
    }
    
    let successCount = 0;
    for (const bookId of wishlist) {
        try {
            await axios.post('/cart/add', { book_id: bookId, quantity: 1 });
            successCount++;
        } catch (error) {
            console.error('Error adding book', bookId);
        }
    }
    
    if (successCount > 0) {
        showNotification(`${successCount} buku ditambahkan ke keranjang`, 'success');
        const cartCount = await getCartCount();
        updateCartCount(cartCount);
    }
});

// Kosongkan semua wishlist
document.getElementById('clearAllWishlist')?.addEventListener('click', () => {
    if (confirm('Yakin ingin menghapus semua buku dari wishlist?')) {
        localStorage.setItem('wishlist', JSON.stringify([]));
        showNotification('Wishlist dikosongkan', 'success');
        renderWishlist();
    }
});

// Ambil jumlah cart
async function getCartCount() {
    try {
        const response = await axios.get('/cart/count');
        return response.data.count || 0;
    } catch (error) {
        return 0;
    }
}

// Load wishlist saat halaman dibuka
document.addEventListener('DOMContentLoaded', renderWishlist);
</script>
@endsection