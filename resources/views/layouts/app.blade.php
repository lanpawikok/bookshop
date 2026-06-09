<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BOOKSHOP - Toko Buku Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .dropdown:hover .dropdown-menu { display: block; }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Top Bar -->
    <div class="bg-gray-900 text-white text-sm py-2">
        <div class="container mx-auto px-4 flex justify-between">
            <span>📞 Customer Service: 1500-789</span>
            <div class="space-x-4">
                <a href="#" class="hover:text-gray-300">Store Location</a>
                <a href="#" class="hover:text-gray-300">Track Order</a>
                <a href="#" class="hover:text-gray-300">Help</a>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="text-2xl font-bold tracking-tight">
                    <span class="text-red-600">BOOK</span><span class="text-gray-800">SHOP</span>
                </a>
                
                <!-- Search Bar -->
                <div class="hidden md:flex flex-1 max-w-xl mx-8">
                    <div class="relative w-full">
                        <input type="text" placeholder="Cari judul buku, penulis, atau penerbit..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500">
                        <button class="absolute right-2 top-2 text-gray-400">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Right Menu -->
                <div class="flex items-center space-x-6">
                    <a href="{{ url('/wishlist') }}" class="text-gray-600 hover:text-red-600">
                        <i class="far fa-heart text-xl"></i>
                    </a>
                    <a href="{{ url('/cart') }}" class="relative text-gray-600 hover:text-red-600" id="cartLink">
                        <i class="fas fa-shopping-bag text-xl"></i>
                        @php
                            $cart = session()->get('cart', []);
                            $cartCount = array_sum(array_column($cart, 'quantity'));
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-3 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[18px] text-center cart-badge">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    
                    @php
                        $user = session('user');
                    @endphp
                    
                    @if($user && isset($user['id']))
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-gray-600 hover:text-red-600">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span class="text-sm">{{ $user['name'] }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg hidden group-hover:block border z-50">
                                @if(in_array($user['role'], ['admin', 'cashier']))
                                    <div class="px-4 py-2 bg-gray-50 border-b">
                                        <p class="text-xs text-gray-500 font-semibold">Menu Admin</p>
                                    </div>
                                    <a href="{{ url('/admin/dashboard') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                        <i class="fas fa-tachometer-alt mr-3 w-5 text-gray-500"></i> Dashboard
                                    </a>
                                    @if($user['role'] == 'admin')
                                    <a href="{{ url('/admin/books') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                        <i class="fas fa-book mr-3 w-5 text-gray-500"></i> Kelola Buku
                                    </a>
                                    <a href="{{ url('/admin/categories') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                        <i class="fas fa-tags mr-3 w-5 text-gray-500"></i> Kelola Kategori
                                    </a>
                                    <a href="{{ url('/admin/publishers') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                        <i class="fas fa-building mr-3 w-5 text-gray-500"></i> Kelola Penerbit
                                    </a>
                                    @endif
                                    <a href="{{ url('/admin/transactions') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                        <i class="fas fa-shopping-cart mr-3 w-5 text-gray-500"></i> Semua Transaksi
                                    </a>
                                    @if($user['role'] == 'admin')
                                    <a href="{{ url('/admin/export') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                        <i class="fas fa-download mr-3 w-5 text-gray-500"></i> Export Data
                                    </a>
                                    <a href="{{ url('/admin/chart') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                        <i class="fas fa-chart-line mr-3 w-5 text-gray-500"></i> Chart Penjualan
                                    </a>
                                    @endif
                                    <hr class="my-1">
                                @endif
                                
                                <div class="px-4 py-2 bg-gray-50 border-b">
                                    <p class="text-xs text-gray-500 font-semibold">Akun Saya</p>
                                </div>
                                <a href="{{ url('/profile') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                    <i class="fas fa-user mr-3 w-5 text-gray-500"></i> Profil Saya
                                </a>
                                <a href="{{ url('/orders') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                    <i class="fas fa-history mr-3 w-5 text-gray-500"></i> Riwayat Pesanan
                                </a>
                                <a href="{{ url('/wishlist') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                                    <i class="fas fa-heart mr-3 w-5 text-gray-500"></i> Wishlist
                                </a>
                                <hr class="my-1">
                                <form action="{{ url('/logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">
                                        <i class="fas fa-sign-out-alt mr-3 w-5"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ url('/login') }}" class="text-gray-600 hover:text-red-600">Sign In</a>
                        <a href="{{ url('/register') }}" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">
                            Sign Up
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Category Navigation -->
        <div class="border-t border-gray-200">
            <div class="container mx-auto px-4">
                <div class="flex space-x-8 py-3 overflow-x-auto">
                    <a href="{{ url('/') }}" class="text-sm font-medium text-gray-700 hover:text-red-600 whitespace-nowrap">Beranda</a>
                    <a href="{{ url('/#books') }}" class="text-sm text-gray-600 hover:text-red-600 whitespace-nowrap">Buku</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-red-600 whitespace-nowrap">Fiksi</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-red-600 whitespace-nowrap">Non-Fiksi</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-red-600 whitespace-nowrap">Bisnis</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-red-600 whitespace-nowrap">Pengembangan Diri</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-red-600 whitespace-nowrap">Teknologi</a>
                    <a href="#" class="text-sm text-gray-600 hover:text-red-600 whitespace-nowrap">Anak-anak</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white pt-12 pb-6 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4"><span class="text-red-500">BOOK</span>SHOP</h3>
                    <p class="text-gray-400 text-sm">Toko buku online terpercaya dengan ribuan koleksi buku berkualitas.</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Informasi</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-white">Karir</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white">Hubungi Kami</a></li>
                        <li><a href="#" class="hover:text-white">Cara Pembayaran</a></li>
                        <li><a href="#" class="hover:text-white">Pengiriman</a></li>
                        <li><a href="#" class="hover:text-white">Pengembalian Barang</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Kontak Kami</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><i class="fas fa-phone mr-2"></i> 1500-789</li>
                        <li><i class="fas fa-envelope mr-2"></i> cs@bookshop.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-400">
                <p>&copy; 2024 BOOKSHOP - All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
        }
        axios.defaults.headers.common['Accept'] = 'application/json';
        
        function showNotification(message, type = 'success') {
            const colors = { success: 'bg-green-500', error: 'bg-red-500', warning: 'bg-yellow-500' };
            const div = document.createElement('div');
            div.className = `fixed top-20 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50`;
            div.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i> ${message}`;
            document.body.appendChild(div);
            setTimeout(() => div.remove(), 3000);
        }
        
        function updateCartCount(count) {
            const cartLink = document.getElementById('cartLink');
            if (!cartLink) return;
            const existingBadge = cartLink.querySelector('.cart-badge');
            if (existingBadge) {
                if (count > 0) {
                    existingBadge.textContent = count;
                } else {
                    existingBadge.remove();
                }
            } else if (count > 0) {
                const badge = document.createElement('span');
                badge.className = 'absolute -top-2 -right-3 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[18px] text-center cart-badge';
                badge.textContent = count;
                cartLink.appendChild(badge);
            }
        }
    </script>
    
    @stack('scripts')
</body>
</html>