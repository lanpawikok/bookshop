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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; background: #fafbfc; }
        .dropdown:hover .dropdown-menu { display: block; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .dropdown-menu {
            animation: fadeIn 0.2s ease-out;
        }
        .nav-link {
            position: relative;
            transition: all 0.2s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #dc2626;
            transition: width 0.25s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .cart-badge {
            transition: all 0.2s ease;
        }
        .avatar-img {
            transition: transform 0.2s ease;
        }
        .avatar-img:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Top Bar -->
    <div class="bg-[#1a1a2e] text-white/70 text-xs py-2.5">
        <div class="container mx-auto px-4 max-w-7xl flex justify-between">
            <div class="flex items-center gap-6">
                <span class="flex items-center gap-1"><i class="fas fa-phone-alt text-red-500"></i> +62 21 1500 789</span>
                <span class="flex items-center gap-1"><i class="fas fa-envelope text-red-500"></i> hello@bookshop.com</span>
                <span class="hidden md:flex items-center gap-1"><i class="fas fa-map-marker-alt text-red-500"></i> Jakarta, Indonesia</span>
            </div>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2 group">
                    <div class="w-8 h-8 bg-gradient-to-br from-red-600 to-red-700 rounded-lg flex items-center justify-center shadow-md group-hover:scale-105 transition">
                        <i class="fas fa-book-open text-white text-sm"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight">
                            <span class="text-red-600">BOOK</span><span class="text-gray-800">SHOP</span>
                        </span>
                        <p class="text-[9px] text-gray-400 leading-3">PREMIUM BOOKSTORE</p>
                    </div>
                </a>
                
                <!-- Search Bar -->
                <div class="hidden lg:flex flex-1 max-w-md mx-8">
                    <div class="relative w-full group">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-red-500 transition"></i>
                        <input type="text" placeholder="Cari judul buku, penulis, atau penerbit..." 
                               class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-full bg-gray-50 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 focus:bg-white transition">
                    </div>
                </div>
                
                <!-- Right Menu -->
                <div class="flex items-center gap-5">
                    <a href="/wishlist" class="text-gray-600 hover:text-red-600 transition relative group">
                        <i class="far fa-heart text-xl"></i>
                        <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap">Wishlist</span>
                    </a>
                    
                    <a href="/cart" class="relative text-gray-600 hover:text-red-600 transition group" id="cartLink">
                        <i class="fas fa-shopping-bag text-xl"></i>
                        @php
                            $cart = session()->get('cart', []);
                            $cartCount = array_sum(array_column($cart, 'quantity'));
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-3 bg-red-600 text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-md cart-badge">
                                {{ $cartCount }}
                            </span>
                        @endif
                        <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap">Keranjang</span>
                    </a>
                    
                    @php
                        $user = session('user');
                        $profilePhoto = session('profile_photo', '');
                    @endphp
                    
                    @if($user && isset($user['id']))
                        <div class="relative group">
                            <button class="flex items-center gap-2 text-gray-600 hover:text-red-600 transition px-3 py-1.5 rounded-full hover:bg-gray-50">
                                @if($profilePhoto && file_exists(public_path('uploads/profiles/' . $profilePhoto)))
                                    <img src="{{ asset('uploads/profiles/' . $profilePhoto) }}" 
                                         alt="Profile" 
                                         class="w-8 h-8 rounded-full object-cover border-2 border-red-500 shadow-sm avatar-img">
                                @else
                                    <div class="w-8 h-8 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-md">
                                        {{ substr($user['name'], 0, 1) }}
                                    </div>
                                @endif
                                <span class="text-sm font-medium">{{ $user['name'] }}</span>
                                <i class="fas fa-chevron-down text-[10px] text-gray-400"></i>
                            </button>
                            <div class="absolute right-0 mt-3 w-64 bg-white rounded-xl shadow-2xl hidden group-hover:block border z-50 overflow-hidden dropdown-menu">
                                @if(in_array($user['role'], ['admin', 'cashier']))
                                    <div class="px-4 py-2 bg-gradient-to-r from-red-500 to-red-600">
                                        <p class="text-xs text-white font-semibold">MENU ADMIN</p>
                                    </div>
                                    <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-tachometer-alt w-4 text-gray-500"></i> Dashboard
                                    </a>
                                    @if($user['role'] == 'admin')
                                    <a href="/admin/books" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-book w-4 text-gray-500"></i> Kelola Buku
                                    </a>
                                    <a href="/admin/categories" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-tags w-4 text-gray-500"></i> Kelola Kategori
                                    </a>
                                    <a href="/admin/publishers" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-building w-4 text-gray-500"></i> Kelola Penerbit
                                    </a>
                                    @endif
                                    <a href="/admin/transactions" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-shopping-cart w-4 text-gray-500"></i> Semua Transaksi
                                    </a>
                                    @if($user['role'] == 'admin')
                                    <a href="/admin/export" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-download w-4 text-gray-500"></i> Export Data
                                    </a>
                                    <a href="/admin/chart" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-chart-line w-4 text-gray-500"></i> Chart Penjualan
                                    </a>
                                    @endif
                                    <div class="border-t my-1"></div>
                                @endif
                                
                                <div class="px-4 py-2 bg-gray-50">
                                    <p class="text-xs text-gray-500 font-semibold">AKUN SAYA</p>
                                </div>
                                <a href="/profile" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                    <i class="fas fa-user w-4 text-gray-500"></i> Profil Saya
                                </a>
                                <a href="/orders" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                    <i class="fas fa-history w-4 text-gray-500"></i> Riwayat Pesanan
                                </a>
                                <a href="/wishlist" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                    <i class="fas fa-heart w-4 text-gray-500"></i> Wishlist
                                </a>
                                <div class="border-t my-1"></div>
                                <form action="/logout" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-gray-50 transition">
                                        <i class="fas fa-sign-out-alt w-4"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/login" class="text-sm text-gray-600 hover:text-red-600 transition">Masuk</a>
                        <a href="/register" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-4 py-2 rounded-full text-sm font-medium hover:from-red-700 hover:to-red-800 transition shadow-md">
                            Daftar
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Category Navigation -->
        <div class="border-t border-gray-100 bg-gray-50/50">
            <div class="container mx-auto px-4 max-w-7xl">
                <div class="flex justify-center gap-8 py-3 text-sm overflow-x-auto">
                    <a href="/" class="nav-link text-gray-700 hover:text-red-600 font-medium">SEMUA BUKU</a>
                    @foreach($categories ?? [] as $category)
                    <a href="/?category={{ $category['id'] }}" class="nav-link text-gray-500 hover:text-red-600">{{ strtoupper($category['name']) }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 pt-12 pb-6 mt-12">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <i class="fas fa-book-open text-2xl text-red-500"></i>
                        <span class="text-xl font-bold tracking-tight text-gray-800">BOOKSHOP</span>
                    </div>
                    <p class="text-gray-400 text-sm">Toko buku online premium dengan koleksi ribuan buku berkualitas dari penulis terbaik dunia.</p>
                    <div class="flex gap-4 mt-6">
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-red-600 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-red-600 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-red-600 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-red-600 hover:text-white transition"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4 text-gray-800">Informasi</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="#" class="hover:text-red-600 transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-red-600 transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-red-600 transition">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-red-600 transition">Karir</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4 text-gray-800">Layanan</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="#" class="hover:text-red-600 transition">Hubungi Kami</a></li>
                        <li><a href="#" class="hover:text-red-600 transition">Cara Pembayaran</a></li>
                        <li><a href="#" class="hover:text-red-600 transition">Pengiriman</a></li>
                        <li><a href="#" class="hover:text-red-600 transition">Pengembalian Barang</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4 text-gray-800">Kontak</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li class="flex items-center gap-2"><i class="fas fa-phone text-red-500 w-4"></i> +62 21 1500 789</li>
                        <li class="flex items-center gap-2"><i class="fas fa-envelope text-red-500 w-4"></i> cs@bookshop.com</li>
                        <li class="flex items-center gap-2"><i class="fas fa-map-marker-alt text-red-500 w-4"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-100 mt-8 pt-6 text-center text-sm text-gray-400">
                <p>&copy; 2024 BOOKSHOP - Premium Bookstore. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken) axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
        axios.defaults.headers.common['Accept'] = 'application/json';
        
        function showNotification(message, type = 'success') {
            const colors = { success: 'bg-green-500', error: 'bg-red-500', warning: 'bg-yellow-500' };
            const div = document.createElement('div');
            div.className = `fixed top-20 right-4 z-50 px-4 py-2.5 rounded-lg text-white text-sm ${colors[type]} shadow-lg`;
            div.innerHTML = message;
            document.body.appendChild(div);
            setTimeout(() => div.remove(), 2500);
        }
        
        function updateCartCount(count) {
            const badge = document.querySelector('#cartLink .cart-badge');
            if (badge) {
                if (count > 0) badge.textContent = count;
                else badge.remove();
            } else if (count > 0) {
                const cartLink = document.getElementById('cartLink');
                const newBadge = document.createElement('span');
                newBadge.className = 'absolute -top-2 -right-3 bg-red-600 text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-md cart-badge';
                newBadge.textContent = count;
                cartLink.appendChild(newBadge);
            }
        }
    </script>
    
    @stack('scripts')
</body>
</html> 