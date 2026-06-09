<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BookShop | Premium Bookstore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%);
        }
        
        .product-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(0px);
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.25);
        }
        
        .category-card {
            transition: all 0.5s ease;
            overflow: hidden;
        }
        
        .category-card:hover {
            transform: scale(1.03);
        }
        
        .category-card:hover .category-overlay {
            opacity: 0.7;
        }
        
        .category-card:hover .category-title {
            transform: translateY(-5px);
            letter-spacing: 2px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(192, 57, 43, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #a93226 0%, #c0392b 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(192, 57, 43, 0.4);
        }
        
        .btn-outline {
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-outline:hover {
            border-color: #e74c3c;
            background: rgba(231, 76, 60, 0.1);
            transform: translateY(-2px);
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-5px);
        }
        
        .newsletter-gradient {
            background: linear-gradient(135deg, #1e2a3a 0%, #0f172a 100%);
        }
        
        .gold-text {
            background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 0.8; }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
        
        .animate-pulse-slow {
            animation: pulse 3s ease-in-out infinite;
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        
        .sale-badge {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            box-shadow: 0 2px 10px rgba(231, 76, 60, 0.3);
        }
        
        .cart-count {
            transition: all 0.2s ease;
        }
        
        .nav-dropdown {
            transition: all 0.2s ease;
        }
        
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 45px;
            height: 45px;
            background: #c0392b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 100;
            box-shadow: 0 4px 15px rgba(192, 57, 43, 0.3);
        }
        
        .scroll-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .scroll-top:hover {
            background: #a93226;
            transform: translateY(-3px);
        }
        
        .testimonial-card {
            background: white;
            transition: all 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -15px rgba(0, 0, 0, 0.1);
        }
        
        .brand-logo {
            filter: grayscale(100%);
            opacity: 0.6;
            transition: all 0.3s ease;
        }
        
        .brand-logo:hover {
            filter: grayscale(0);
            opacity: 1;
        }
    </style>
</head>
<body class="bg-white">

    <!-- Top Bar -->
    <div class="bg-gray-900 text-white text-xs py-2.5">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <span class="flex items-center gap-1"><i class="fas fa-phone-alt text-red-500"></i> +62 21 1500 789</span>
                <span class="flex items-center gap-1"><i class="fas fa-envelope text-red-500"></i> hello@bookshop.com</span>
                <span class="hidden md:flex items-center gap-1"><i class="fas fa-map-marker-alt text-red-500"></i> Jakarta, Indonesia</span>
            </div>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-red-500 transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-red-500 transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-red-500 transition"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-red-500 transition"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-lg sticky top-0 z-50 transition-all duration-300">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-2 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-700 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-105 transition">
                        <i class="fas fa-book-open text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-serif font-bold tracking-tight">
                        <span class="text-red-600">BOOK</span><span class="text-gray-800">SHOP</span>
                    </span>
                </a>
                
                <!-- Search Bar -->
                <div class="hidden lg:flex flex-1 max-w-md mx-10">
                    <div class="relative w-full group">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-red-500 transition"></i>
                        <input type="text" placeholder="Cari judul buku, penulis, atau penerbit..." 
                               class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-full bg-gray-50 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 focus:bg-white transition">
                        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 transition px-3 py-1">
                            Cari
                        </button>
                    </div>
                </div>
                
                <!-- Right Menu -->
                <div class="flex items-center space-x-5">
                    <a href="/wishlist" class="text-gray-600 hover:text-red-600 transition relative group">
                        <i class="far fa-heart text-xl"></i>
                        <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition">Wishlist</span>
                    </a>
                    
                    <a href="/cart" class="relative text-gray-600 hover:text-red-600 transition group" id="cartLink">
                        <i class="fas fa-shopping-bag text-xl"></i>
                        @php
                            $cart = session()->get('cart', []);
                            $cartCount = array_sum(array_column($cart, 'quantity'));
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-3 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center cart-badge shadow-md">
                                {{ $cartCount }}
                            </span>
                        @endif
                        <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition">Keranjang</span>
                    </a>
                    
                    @php
                        $user = session('user');
                    @endphp
                    
                    @if($user && isset($user['id']))
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-gray-600 hover:text-red-600 transition px-3 py-1.5 rounded-full hover:bg-gray-50">
                                <div class="w-8 h-8 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-md">
                                    {{ substr($user['name'], 0, 1) }}
                                </div>
                                <span class="text-sm font-medium">{{ $user['name'] }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute right-0 mt-3 w-64 bg-white rounded-xl shadow-2xl hidden group-hover:block border z-50 overflow-hidden transform transition-all duration-200">
                                @if(in_array($user['role'], ['admin', 'cashier']))
                                    <div class="px-4 py-2 bg-gradient-to-r from-red-500 to-red-600">
                                        <p class="text-xs text-white font-semibold tracking-wide">MENU ADMIN</p>
                                    </div>
                                    <a href="/admin/dashboard" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-tachometer-alt mr-3 w-5 text-gray-500"></i> Dashboard
                                    </a>
                                    @if($user['role'] == 'admin')
                                    <a href="/admin/books" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-book mr-3 w-5 text-gray-500"></i> Kelola Buku
                                    </a>
                                    <a href="/admin/categories" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-tags mr-3 w-5 text-gray-500"></i> Kelola Kategori
                                    </a>
                                    <a href="/admin/publishers" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-building mr-3 w-5 text-gray-500"></i> Kelola Penerbit
                                    </a>
                                    @endif
                                    <a href="/admin/transactions" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-shopping-cart mr-3 w-5 text-gray-500"></i> Semua Transaksi
                                    </a>
                                    @if($user['role'] == 'admin')
                                    <a href="/admin/export" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-download mr-3 w-5 text-gray-500"></i> Export Data
                                    </a>
                                    <a href="/admin/chart" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                        <i class="fas fa-chart-line mr-3 w-5 text-gray-500"></i> Chart Penjualan
                                    </a>
                                    @endif
                                    <div class="border-t my-1"></div>
                                @endif
                                
                                <div class="px-4 py-2 bg-gray-50">
                                    <p class="text-xs text-gray-500 font-semibold tracking-wide">AKUN SAYA</p>
                                </div>
                                <a href="/profile" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                    <i class="fas fa-user mr-3 w-5 text-gray-500"></i> Profil Saya
                                </a>
                                <a href="/orders" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                    <i class="fas fa-history mr-3 w-5 text-gray-500"></i> Riwayat Pesanan
                                </a>
                                <a href="/wishlist" class="flex items-center px-4 py-2.5 text-sm hover:bg-gray-50 transition">
                                    <i class="fas fa-heart mr-3 w-5 text-gray-500"></i> Wishlist
                                </a>
                                <div class="border-t my-1"></div>
                                <form action="/logout" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-gray-50 transition">
                                        <i class="fas fa-sign-out-alt mr-3 w-5"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/login" class="text-gray-600 hover:text-red-600 transition text-sm font-medium">Masuk</a>
                        <a href="/register" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-5 py-2 rounded-full text-sm font-medium hover:from-red-700 hover:to-red-800 transition shadow-md hover:shadow-lg">
                            Daftar Gratis
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Category Navigation -->
        <div class="border-t border-gray-100 bg-gray-50/80">
            <div class="container mx-auto px-4">
                <div class="flex justify-center space-x-8 py-3 overflow-x-auto">
                    <a href="/" class="text-sm font-semibold text-gray-700 hover:text-red-600 transition relative group">
                        SEMUA BUKU
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-red-600 group-hover:w-full transition-all"></span>
                    </a>
                    @foreach($categories as $category)
                    <a href="/?category={{ $category['id'] }}" class="text-sm text-gray-600 hover:text-red-600 transition relative group">
                        {{ strtoupper($category['name']) }}
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-red-600 group-hover:w-full transition-all"></span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Banner Premium -->
    <div class="hero-gradient text-white relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-20 left-10 w-72 h-72 bg-red-500 rounded-full blur-3xl animate-pulse-slow"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-orange-500 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1.5s;"></div>
        </div>
        
        <div class="container mx-auto px-4 py-24 relative z-10">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="animate-fadeInUp">
                    <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6 leading-tight">
                        Discover Your Next<br>
                        <span class="gold-text">Great Read</span>
                    </h1>
                    <p class="text-gray-300 text-lg mb-8 leading-relaxed max-w-md">
                        Temukan ribuan koleksi buku terbaik dari penulis ternama dunia. 
                        Nikmati pengalaman berbelanja buku yang premium dan eksklusif.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="#books" class="btn-primary px-8 py-3.5 rounded-full font-semibold flex items-center gap-2 shadow-lg">
                            Shop Now <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition"></i>
                        </a>
                        <a href="/promo" class="btn-outline px-8 py-3.5 rounded-full font-semibold flex items-center gap-2">
                            View Promo <i class="fas fa-tag"></i>
                        </a>
                    </div>
                </div>
                <div class="relative animate-fadeInUp delay-200">
                    <div class="relative z-10 transform hover:scale-105 transition duration-700">
                        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=600&h=500&fit=crop" alt="Hero" class="rounded-2xl shadow-2xl">
                    </div>
                    <!-- Floating Card -->
                    <div class="absolute -bottom-6 -left-6 bg-white/10 backdrop-blur-md rounded-xl p-4 animate-float">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-star text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-white font-bold text-2xl">4.8/5</p>
                                <p class="text-xs text-gray-300">Rating Pembaca</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="container mx-auto px-4 pb-20 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="stat-card rounded-2xl p-6 text-center transform hover:scale-105 transition">
                    <i class="fas fa-book text-3xl text-red-500 mb-3"></i>
                    <div class="text-3xl font-bold">10,000+</div>
                    <div class="text-sm text-gray-400">Koleksi Buku</div>
                </div>
                <div class="stat-card rounded-2xl p-6 text-center transform hover:scale-105 transition">
                    <i class="fas fa-users text-3xl text-red-500 mb-3"></i>
                    <div class="text-3xl font-bold">50,000+</div>
                    <div class="text-sm text-gray-400">Pembaca Puas</div>
                </div>
                <div class="stat-card rounded-2xl p-6 text-center transform hover:scale-105 transition">
                    <i class="fas fa-trophy text-3xl text-red-500 mb-3"></i>
                    <div class="text-3xl font-bold">100+</div>
                    <div class="text-sm text-gray-400">Penulis Terbaik</div>
                </div>
                <div class="stat-card rounded-2xl p-6 text-center transform hover:scale-105 transition">
                    <i class="fas fa-star text-3xl text-red-500 mb-3"></i>
                    <div class="text-3xl font-bold">4.8/5</div>
                    <div class="text-sm text-gray-400">Rating Pelanggan</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Promo Banner -->
    <div class="container mx-auto px-4 -mt-10 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            <div class="bg-white rounded-xl shadow-lg p-5 flex items-center gap-4 hover:shadow-xl transition transform hover:-translate-y-1 group">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center group-hover:bg-red-200 transition">
                    <i class="fas fa-truck text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800">Free Shipping</p>
                    <p class="text-xs text-gray-500">Min. belanja Rp150.000</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-5 flex items-center gap-4 hover:shadow-xl transition transform hover:-translate-y-1 group">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center group-hover:bg-red-200 transition">
                    <i class="fas fa-percent text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800">Member Discount</p>
                    <p class="text-xs text-gray-500">Diskon 20% untuk member baru</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-5 flex items-center gap-4 hover:shadow-xl transition transform hover:-translate-y-1 group">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center group-hover:bg-red-200 transition">
                    <i class="fas fa-credit-card text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800">Secure Payment</p>
                    <p class="text-xs text-gray-500">Pembayaran aman & terpercaya</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-5 flex items-center gap-4 hover:shadow-xl transition transform hover:-translate-y-1 group">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center group-hover:bg-red-200 transition">
                    <i class="fas fa-exchange-alt text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800">14 Days Return</p>
                    <p class="text-xs text-gray-500">Garansi pengembalian barang</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Best Seller Section -->
    <div id="books" class="container mx-auto px-4 py-20">
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-red-50 text-red-600 rounded-full text-sm mb-5">
                <i class="fas fa-fire text-red-500"></i>
                <span class="font-semibold">BEST SELLER</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-800 mb-4">Buku Paling Laris</h2>
            <p class="text-gray-500 max-w-md mx-auto">Koleksi buku terbaik yang paling banyak dibaca minggu ini</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            @forelse($books as $index => $book)
            <div class="product-card bg-white rounded-xl overflow-hidden shadow-lg cursor-pointer group">
                <a href="/product/{{ $book['id'] }}">
                    <div class="relative overflow-hidden h-80 bg-gradient-to-b from-gray-50 to-white">
                        @if($book['cover_image'])
                            <img src="http://localhost:8000/uploads/{{ $book['cover_image'] }}" alt="{{ $book['title'] }}" class="w-full h-full object-contain p-4 group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-book-open text-5xl text-gray-300"></i>
                            </div>
                        @endif
                        @if($index < 3)
                            <div class="absolute top-3 left-3 sale-badge text-white text-xs px-3 py-1.5 rounded-full shadow-lg flex items-center gap-1">
                                <i class="fas fa-crown text-xs"></i>
                                <span class="font-semibold">BEST SELLER</span>
                            </div>
                        @endif
                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center">
                            <span class="bg-white text-gray-800 px-4 py-2 rounded-full text-sm font-semibold shadow-lg transform translate-y-4 group-hover:translate-y-0 transition">
                                <i class="fas fa-eye mr-2"></i> Quick View
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="text-xs text-gray-500 mb-1">{{ $book['category_name'] ?? 'General' }}</p>
                        <h3 class="font-bold text-gray-800 text-sm mb-1 line-clamp-2 group-hover:text-red-600 transition">{{ $book['title'] }}</h3>
                        <div class="flex items-center mb-2">
                            <div class="flex text-yellow-400 text-xs">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <span class="text-gray-400 text-xs ml-2">(4.8)</span>
                            <span class="text-gray-400 text-xs ml-2">• 1.2k terjual</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-red-600 font-bold text-lg">Rp {{ number_format($book['price'], 0, ',', '.') }}</p>
                            <p class="text-gray-400 text-xs line-through">Rp {{ number_format($book['price'] * 1.2, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </a>
                <div class="px-4 pb-4">
                    <button onclick="addToCart({{ $book['id'] }})" class="w-full bg-gray-900 text-white py-2.5 rounded-full hover:bg-red-600 transition text-sm font-medium add-to-cart-btn flex items-center justify-center gap-2 group">
                        <i class="fas fa-shopping-cart text-xs group-hover:scale-110 transition"></i>
                        <span>Tambah ke Keranjang</span>
                    </button>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-5">
                    <i class="fas fa-book-open text-4xl text-gray-400"></i>
                </div>
                <p class="text-gray-500 text-lg">Belum ada buku tersedia</p>
                <p class="text-sm text-gray-400 mt-2">Silakan tambah buku melalui admin panel</p>
            </div>
            @endforelse
        </div>
        
        <!-- Load More Button -->
        <div class="text-center mt-12">
            <button class="border-2 border-gray-300 text-gray-600 px-8 py-3 rounded-full font-semibold hover:border-red-600 hover:text-red-600 transition inline-flex items-center gap-2 group">
                <span>Load More</span>
                <i class="fas fa-arrow-right text-sm group-hover:translate-x-1 transition"></i>
            </button>
        </div>
    </div>

    <!-- Brand Partners -->
    <div class="border-t border-b border-gray-100 py-8 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12">
                <img src="https://img.magnific.com/vektor-premium/set-ikon-logo-google-ikon-google-mencari-ikon-vektor_981536-453.jpg?semt=ais_hybrid&w=740&q=80" alt="Google" class="h-6 brand-logo">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/Microsoft_logo.svg/3840px-Microsoft_logo.svg.png" alt="Microsoft" class="h-6 brand-logo">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQIh596MqFfIg-JDb6cNirO2Z5dyOrJ6DB1YQ&s" alt="Apple" class="h-8 brand-logo">
                <img src="https://www.logo.wine/a/logo/Amazon_Web_Services/Amazon_Web_Services-Logo.wine.svg" alt="Amazon" class="h-6 brand-logo">
            </div>
        </div>
    </div>

    <!-- Featured Categories Premium -->
    <div class="bg-gray-50 py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-white shadow-sm rounded-full text-sm mb-5">
                    <i class="fas fa-th-large text-red-600"></i>
                    <span class="font-semibold text-gray-700">KATEGORI POPULER</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-gray-800 mb-4">Jelajahi Kategori</h2>
                <p class="text-gray-500 max-w-md mx-auto">Temukan buku favoritmu berdasarkan kategori</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="category-card relative overflow-hidden rounded-2xl group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=400&h=300&fit=crop" alt="Fiksi" class="w-full h-64 object-cover">
                    <div class="category-overlay absolute inset-0 bg-gradient-to-t from-black/60 to-black/20 group-hover:bg-black/50 transition"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <h3 class="category-title text-white text-2xl font-bold transform transition group-hover:translate-y-[-10px]">Fiksi</h3>
                        <p class="text-white/80 text-sm mt-2 opacity-0 group-hover:opacity-100 transition">1,234 buku</p>
                    </div>
                </div>
                <div class="category-card relative overflow-hidden rounded-2xl group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1457369804613-52c61a468e7d?w=400&h=300&fit=crop" alt="Non-Fiksi" class="w-full h-64 object-cover">
                    <div class="category-overlay absolute inset-0 bg-gradient-to-t from-black/60 to-black/20 group-hover:bg-black/50 transition"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <h3 class="category-title text-white text-2xl font-bold transform transition group-hover:translate-y-[-10px]">Non-Fiksi</h3>
                        <p class="text-white/80 text-sm mt-2 opacity-0 group-hover:opacity-100 transition">892 buku</p>
                    </div>
                </div>
                <div class="category-card relative overflow-hidden rounded-2xl group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=400&h=300&fit=crop" alt="Bisnis" class="w-full h-64 object-cover">
                    <div class="category-overlay absolute inset-0 bg-gradient-to-t from-black/60 to-black/20 group-hover:bg-black/50 transition"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <h3 class="category-title text-white text-2xl font-bold transform transition group-hover:translate-y-[-10px]">Bisnis</h3>
                        <p class="text-white/80 text-sm mt-2 opacity-0 group-hover:opacity-100 transition">567 buku</p>
                    </div>
                </div>
                <div class="category-card relative overflow-hidden rounded-2xl group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1509228468518-180dd4864904?w=400&h=300&fit=crop" alt="Anak" class="w-full h-64 object-cover">
                    <div class="category-overlay absolute inset-0 bg-gradient-to-t from-black/60 to-black/20 group-hover:bg-black/50 transition"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <h3 class="category-title text-white text-2xl font-bold transform transition group-hover:translate-y-[-10px]">Anak-anak</h3>
                        <p class="text-white/80 text-sm mt-2 opacity-0 group-hover:opacity-100 transition">432 buku</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Newsletter Premium -->
    <div class="newsletter-gradient py-20">
        <div class="container mx-auto px-4 text-center">
            <div class="max-w-2xl mx-auto">
                <div class="w-20 h-20 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-5">
                    <i class="fas fa-envelope-open-text text-3xl text-red-500"></i>
                </div>
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-white mb-3">Dapatkan Update Promo Terbaru</h2>
                <p class="text-gray-300 mb-8">Berlangganan newsletter dan dapatkan kupon diskon 10% untuk pembelian pertama</p>
                <div class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                    <input type="email" placeholder="Masukkan email Anda" class="flex-1 px-5 py-3 rounded-full focus:outline-none focus:ring-2 focus:ring-red-500 bg-white/10 border border-white/20 text-white placeholder-gray-400">
                    <button class="bg-gradient-to-r from-red-600 to-red-700 text-white px-8 py-3 rounded-full hover:from-red-700 hover:to-red-800 transition shadow-lg font-semibold inline-flex items-center gap-2 justify-center">
                        Subscribe <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
                <p class="text-gray-400 text-xs mt-4">No spam, hanya promo menarik sekali seminggu</p>
            </div>
        </div>
    </div>

    <!-- Footer Premium -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-book-open text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-serif font-bold">BOOKSHOP</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">Toko buku online premium dengan koleksi ribuan buku berkualitas dari penulis terbaik dunia.</p>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition transform hover:scale-110"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition transform hover:scale-110"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition transform hover:scale-110"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition transform hover:scale-110"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4">Informasi</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2"><i class="fas fa-chevron-right text-red-500 text-xs"></i> Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2"><i class="fas fa-chevron-right text-red-500 text-xs"></i> Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2"><i class="fas fa-chevron-right text-red-500 text-xs"></i> Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2"><i class="fas fa-chevron-right text-red-500 text-xs"></i> Karir</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4">Layanan</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2"><i class="fas fa-chevron-right text-red-500 text-xs"></i> Hubungi Kami</a></li>
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2"><i class="fas fa-chevron-right text-red-500 text-xs"></i> Cara Pembayaran</a></li>
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2"><i class="fas fa-chevron-right text-red-500 text-xs"></i> Pengiriman</a></li>
                        <li><a href="#" class="hover:text-white transition flex items-center gap-2"><i class="fas fa-chevron-right text-red-500 text-xs"></i> Pengembalian Barang</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-4">Kontak</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-center gap-3"><i class="fas fa-phone text-red-500 w-5"></i> +62 21 1500 789</li>
                        <li class="flex items-center gap-3"><i class="fas fa-envelope text-red-500 w-5"></i> hello@bookshop.com</li>
                        <li class="flex items-center gap-3"><i class="fas fa-map-marker-alt text-red-500 w-5"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-10 pt-6 text-center text-sm text-gray-500">
                <p>&copy; 2024 BOOKSHOP - Premium Bookstore. All rights reserved. | Made with <i class="fas fa-heart text-red-500"></i> for readers</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <div class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <script>
        // Set CSRF token untuk axios
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
        }
        axios.defaults.headers.common['Accept'] = 'application/json';
        
        function showNotification(message, type = 'success') {
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-yellow-500',
                info: 'bg-blue-500'
            };
            const div = document.createElement('div');
            div.className = `fixed top-24 right-4 ${colors[type]} text-white px-5 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 flex items-center gap-2`;
            div.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${message}`;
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
                badge.className = 'absolute -top-2 -right-3 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center cart-badge shadow-md';
                badge.textContent = count;
                cartLink.appendChild(badge);
            }
        }
        
        async function addToCart(bookId) {
            const isLoggedIn = {{ session('user') ? 'true' : 'false' }};
            
            if (!isLoggedIn) {
                showNotification('Silakan login terlebih dahulu', 'error');
                setTimeout(() => {
                    window.location.href = '/login';
                }, 1500);
                return;
            }
            
            try {
                const response = await axios.post('/cart/add', {
                    book_id: bookId,
                    quantity: 1
                });
                
                if (response.data.success) {
                    showNotification(response.data.message, 'success');
                    if (response.data.cartCount !== undefined) {
                        updateCartCount(response.data.cartCount);
                    }
                }
            } catch (error) {
                if (error.response?.status === 401) {
                    showNotification('Silakan login terlebih dahulu', 'error');
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 1500);
                } else {
                    showNotification('Gagal menambahkan ke keranjang', 'error');
                }
            }
        }
        
        // Scroll to Top
        const scrollTop = document.getElementById('scrollTop');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollTop.classList.add('show');
            } else {
                scrollTop.classList.remove('show');
            }
        });
        
        scrollTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Navbar background change on scroll
        const nav = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('shadow-xl');
            } else {
                nav.classList.remove('shadow-xl');
            }
        });
    </script>
</body>
</html>