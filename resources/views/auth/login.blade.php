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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 0.8; }
        }
        @keyframes shine {
            0% { left: -100%; }
            20% { left: 100%; }
            100% { left: 100%; }
        }
        
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-fadeUp { animation: fadeInUp 0.6s ease-out; }
        .animate-pulse-slow { animation: pulse 3s ease-in-out infinite; }
        
        .hero-bg {
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
            animation: rotate 25s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .input-field {
            transition: all 0.3s ease;
            border: 1.5px solid #e2e8f0;
            background: white;
        }
        .input-field:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
            transform: translateY(-2px);
        }
        
        .btn-login {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 50%, #b91c1c 100%);
            background-size: 200% auto;
            transition: all 0.4s ease;
            box-shadow: 0 5px 20px rgba(239, 68, 68, 0.3);
        }
        .btn-login:hover {
            background-position: right center;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.4);
        }
        
        .social-btn {
            transition: all 0.3s ease;
            border: 1.5px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }
        .social-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        .social-btn:hover::before { left: 100%; }
        .social-btn:hover {
            border-color: #ef4444;
            background: #fef2f2;
            transform: translateY(-2px);
        }
        
        .brand-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }
        .brand-card:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-5px);
        }
        
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
            z-index: 0;
        }
        
        .login-card {
            background: white;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
        }
        
        .feature-item {
            transition: all 0.3s ease;
        }
        .feature-item:hover {
            transform: translateX(5px);
        }
        
        .password-strength {
            height: 4px;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="min-h-screen relative overflow-hidden">
    
    <!-- Animated Background -->
    <div class="hero-bg fixed inset-0"></div>
    
    <!-- Floating Shapes -->
    <div class="floating-shape w-96 h-96 bg-red-500 top-10 -left-48 animate-float"></div>
    <div class="floating-shape w-80 h-80 bg-purple-500 bottom-10 -right-48 animate-float" style="animation-delay: 2s;"></div>
    <div class="floating-shape w-64 h-64 bg-orange-500 top-1/2 left-1/2 animate-pulse-slow"></div>
    
    <div class="relative z-10 min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-6xl w-full mx-auto animate-fadeUp">
            <div class="grid md:grid-cols-2 gap-0 rounded-3xl overflow-hidden shadow-2xl login-card">
                
                <!-- Left Side - Branding Premium -->
                <div class="hero-bg text-white p-10 flex flex-col justify-between relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-10">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-book-open text-white text-xl"></i>
                            </div>
                            <div>
                                <span class="text-2xl font-bold tracking-tight">BOOKSHOP</span>
                                <p class="text-xs text-gray-300">Premium Bookstore</p>
                            </div>
                        </div>
                        
                        <div class="mb-8">
                            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur rounded-full px-4 py-1.5 mb-6">
                                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                                <span class="text-xs tracking-wide">Aman & Terpercaya</span>
                            </div>
                        </div>
                        
                        <h2 class="text-4xl font-bold mb-4 leading-tight">Selamat Datang<br>Kembali!</h2>
                        <p class="text-gray-300 text-sm leading-relaxed mb-8">Masuk untuk melanjutkan belanja buku favorit Anda dan nikmati berbagai promo menarik.</p>
                        
                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-3 mb-8">
                            <div class="brand-card rounded-xl p-3 text-center">
                                <div class="text-xl font-bold">10K+</div>
                                <div class="text-[10px] text-gray-400">Buku</div>
                            </div>
                            <div class="brand-card rounded-xl p-3 text-center">
                                <div class="text-xl font-bold">50K+</div>
                                <div class="text-[10px] text-gray-400">Pembaca</div>
                            </div>
                            <div class="brand-card rounded-xl p-3 text-center">
                                <div class="text-xl font-bold">4.8★</div>
                                <div class="text-[10px] text-gray-400">Rating</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-3 relative z-10">
                        <div class="feature-item flex items-center gap-3 text-white/80">
                            <div class="w-6 h-6 bg-green-500/20 rounded-full flex items-center justify-center"><i class="fas fa-check-circle text-green-400 text-xs"></i></div>
                            <span class="text-sm">Gratis ongkir untuk pembelian pertama</span>
                        </div>
                        <div class="feature-item flex items-center gap-3 text-white/80">
                            <div class="w-6 h-6 bg-green-500/20 rounded-full flex items-center justify-center"><i class="fas fa-check-circle text-green-400 text-xs"></i></div>
                            <span class="text-sm">Diskon 20% untuk member baru</span>
                        </div>
                        <div class="feature-item flex items-center gap-3 text-white/80">
                            <div class="w-6 h-6 bg-green-500/20 rounded-full flex items-center justify-center"><i class="fas fa-check-circle text-green-400 text-xs"></i></div>
                            <span class="text-sm">Pembayaran aman & terpercaya</span>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-white/10 relative z-10">
                        <p class="text-gray-400 text-xs flex items-center gap-2">
                            <i class="fas fa-users"></i> Bergabunglah dengan ribuan pembaca setia kami
                        </p>
                    </div>
                </div>
                
                <!-- Right Side - Login Form Premium -->
                <div class="bg-white p-10">
                    <div class="mb-8 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-red-50 to-red-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user-circle text-3xl text-red-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Masuk ke Akun</h3>
                        <p class="text-gray-500 text-sm mt-2">Belum punya akun? 
                            <a href="{{ route('register') }}" class="text-red-600 font-semibold hover:text-red-700 transition">Daftar sekarang</a>
                        </p>
                    </div>
                    
                    <form id="loginForm" class="space-y-5">
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Alamat Email</label>
                            <div class="relative group">
                                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-red-500 transition"></i>
                                <input type="email" id="email" 
                                       class="input-field w-full pl-12 pr-4 py-3.5 rounded-xl focus:outline-none"
                                       placeholder="admin@bookshop.com" required>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Kata Sandi</label>
                            <div class="relative group">
                                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-red-500 transition"></i>
                                <input type="password" id="password" 
                                       class="input-field w-full pl-12 pr-12 py-3.5 rounded-xl focus:outline-none"
                                       placeholder="••••••••" required>
                                <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                                    <i class="far fa-eye-slash" id="toggleIcon"></i>
                                </button>
                            </div>
                            <div class="password-strength bg-gray-200 rounded-full mt-2 overflow-hidden">
                                <div class="h-full bg-green-500 rounded-full" style="width: 0%;"></div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span class="text-sm text-gray-600">Ingat saya</span>
                            </label>
                            <a href="#" class="text-sm text-red-600 hover:text-red-700 font-medium transition">Lupa password?</a>
                        </div>
                        
                        <button type="submit" 
                                class="btn-login w-full text-white py-3.5 rounded-xl font-semibold flex items-center justify-center gap-2 relative overflow-hidden group">
                            <span class="relative z-10 flex items-center gap-2">
                                <i class="fas fa-sign-in-alt"></i> Masuk
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-500"></div>
                        </button>
                    </form>
                    
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                        <div class="relative flex justify-center"><span class="px-4 bg-white text-gray-400 text-sm">Atau masuk dengan</span></div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <button class="social-btn flex items-center justify-center gap-2 py-3 rounded-xl text-sm font-medium text-gray-700">
                            <i class="fab fa-google text-red-500"></i> Google
                        </button>
                        <button class="social-btn flex items-center justify-center gap-2 py-3 rounded-xl text-sm font-medium text-gray-700">
                            <i class="fab fa-facebook text-blue-600"></i> Facebook
                        </button>
                    </div>
                    
                    <div class="mt-6 p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl">
                        <div class="flex items-center justify-center gap-4 text-xs text-gray-500">
                            <span><i class="fas fa-lock text-green-500 mr-1"></i> 100% Aman</span>
                            <span><i class="fas fa-shield-alt text-green-500 mr-1"></i> Enkripsi SSL</span>
                            <span><i class="fas fa-credit-card text-green-500 mr-1"></i> Pembayaran Aman</span>
                        </div>
                    </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
        axios.defaults.headers.common['Accept'] = 'application/json';
        
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.querySelector('.password-strength div');
        
        passwordInput.addEventListener('input', function() {
            const val = this.value.length;
            let width = 0;
            let color = '#ef4444';
            if (val === 0) width = 0;
            else if (val < 4) { width = 25; color = '#ef4444'; }
            else if (val < 8) { width = 50; color = '#f59e0b'; }
            else { width = 100; color = '#10b981'; }
            strengthBar.style.width = width + '%';
            strengthBar.style.backgroundColor = color;
        });
        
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
                alert('Login gagal! Periksa kembali email dan password Anda.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>