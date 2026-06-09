<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk | BOOKSHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .input-group:focus-within {
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="bg-cover bg-center bg-no-repeat min-h-screen" style="background-image: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=1920&h=1080&fit=crop'); background-attachment: fixed;">
    
    <!-- Overlay -->
    <div class="fixed inset-0 bg-gradient-to-r from-gray-900/90 to-gray-800/80"></div>
    
    <div class="relative min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-6xl w-full mx-auto">
            <div class="grid md:grid-cols-2 gap-0 rounded-2xl overflow-hidden shadow-2xl">
                
                <!-- Left Side - Branding -->
                <div class="bg-gradient-to-br from-red-700 to-red-800 p-8 flex flex-col justify-between min-h-[500px]">
                    <div>
                        <div class="flex items-center space-x-2 mb-8">
                            <i class="fas fa-book-open text-3xl text-white"></i>
                            <span class="text-2xl font-bold text-white">BOOKSHOP</span>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-4">Selamat Datang Kembali!</h2>
                        <p class="text-red-100 mb-8 leading-relaxed">Masuk untuk melanjutkan belanja buku favorit Anda dan nikmati berbagai promo menarik.</p>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3 text-white/80">
                            <i class="fas fa-check-circle text-green-400"></i>
                            <span class="text-sm">Gratis ongkir untuk pembelian pertama</span>
                        </div>
                        <div class="flex items-center space-x-3 text-white/80">
                            <i class="fas fa-check-circle text-green-400"></i>
                            <span class="text-sm">Diskon 20% untuk member baru</span>
                        </div>
                        <div class="flex items-center space-x-3 text-white/80">
                            <i class="fas fa-check-circle text-green-400"></i>
                            <span class="text-sm">Pembayaran aman & terpercaya</span>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-red-600">
                        <p class="text-red-100 text-xs">Bergabunglah dengan ribuan pembaca setia kami</p>
                    </div>
                </div>
                
                <!-- Right Side - Login Form -->
                <div class="bg-white p-8">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">Masuk ke Akun</h3>
                        <p class="text-gray-500 text-sm mt-1">Belum punya akun? 
                            <a href="{{ route('register') }}" class="text-red-600 font-semibold hover:text-red-700">Daftar sekarang</a>
                        </p>
                    </div>
                    
                    <form id="loginForm" class="space-y-5">
                        <div class="input-group">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Alamat Email</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="email" id="email" 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition"
                                       placeholder="admin@bookshop.com" required>
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Kata Sandi</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="password" id="password" 
                                       class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition"
                                       placeholder="••••••••" required>
                                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i class="far fa-eye-slash" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                            </label>
                            <a href="#" class="text-sm text-red-600 hover:text-red-700 font-medium">Lupa password?</a>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition duration-300 transform hover:scale-[1.01]">
                            <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                        </button>
                    </form>
                    
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-3 bg-white text-gray-500">Atau masuk dengan</span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <button class="flex items-center justify-center gap-2 border border-gray-300 py-2 rounded-lg hover:bg-gray-50 transition">
                            <i class="fab fa-google text-red-500"></i>
                            <span class="text-sm">Google</span>
                        </button>
                        <button class="flex items-center justify-center gap-2 border border-gray-300 py-2 rounded-lg hover:bg-gray-50 transition">
                            <i class="fab fa-facebook text-blue-600"></i>
                            <span class="text-sm">Facebook</span>
                        </button>
                    </div>
                    
                    <div class="mt-6 p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 text-center">
                            <i class="fas fa-shield-alt mr-1"></i> 
                            Data Anda aman dan terenkripsi
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Set CSRF token untuk semua axios request
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
        axios.defaults.headers.common['Accept'] = 'application/json';
        
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
        
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
            submitBtn.disabled = true;
            
            try {
                const response = await axios.post('/api/login', { email, password });
                if (response.data.success) {
                    window.location.href = response.data.redirect;
                } else {
                    alert(response.data.message);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                if (error.response) {
                    alert('Error: ' + (error.response.data.message || 'Login gagal'));
                } else {
                    alert('Login gagal! Periksa kembali email dan password Anda.');
                }
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>