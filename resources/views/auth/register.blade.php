<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | BOOKSHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .input-group:focus-within {
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="bg-cover bg-center bg-no-repeat min-h-screen" style="background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1920&h=1080&fit=crop'); background-attachment: fixed;">
    
    <!-- Overlay -->
    <div class="fixed inset-0 bg-gradient-to-r from-gray-900/90 to-gray-800/80"></div>
    
    <div class="relative min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-6xl w-full mx-auto">
            <div class="grid md:grid-cols-2 gap-0 rounded-2xl overflow-hidden shadow-2xl">
                
                <!-- Left Side - Branding -->
                <div class="bg-gradient-to-br from-red-700 to-red-800 p-8 flex flex-col justify-between min-h-[550px]">
                    <div>
                        <div class="flex items-center space-x-2 mb-8">
                            <i class="fas fa-book-open text-3xl text-white"></i>
                            <span class="text-2xl font-bold text-white">BOOKSHOP</span>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-4">Bergabung Bersama Kami!</h2>
                        <p class="text-red-100 mb-8 leading-relaxed">Daftar sekarang dan dapatkan akses ke ribuan koleksi buku terbaik dengan harga spesial.</p>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3 text-white/90">
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-gift text-sm text-white"></i>
                            </div>
                            <span class="text-sm">Voucher diskon 20% untuk pembelian pertama</span>
                        </div>
                        <div class="flex items-center space-x-3 text-white/90">
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-truck text-sm text-white"></i>
                            </div>
                            <span class="text-sm">Gratis ongkir minimal belanja Rp100.000</span>
                        </div>
                        <div class="flex items-center space-x-3 text-white/90">
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-star text-sm text-white"></i>
                            </div>
                            <span class="text-sm">Poin reward untuk setiap pembelian</span>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-red-600">
                        <p class="text-red-100 text-xs">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold underline">Masuk di sini</a></p>
                    </div>
                </div>
                
                <!-- Right Side - Register Form -->
                <div class="bg-white p-8 overflow-y-auto max-h-[600px]">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h3>
                        <p class="text-gray-500 text-sm mt-1">Isi data diri Anda dengan benar</p>
                    </div>
                    
                    <form id="registerForm" class="space-y-4">
                        <div class="input-group">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Nama Lengkap</label>
                            <div class="relative">
                                <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" id="name" 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition"
                                       placeholder="Budi Santoso" required>
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Alamat Email</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="email" id="email" 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition"
                                       placeholder="budi@email.com" required>
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Nomor Telepon</label>
                            <div class="relative">
                                <i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="tel" id="phone" 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition"
                                       placeholder="0812 3456 7890">
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Kata Sandi</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="password" id="password" 
                                       class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition"
                                       placeholder="Minimal 6 karakter" required>
                                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i class="far fa-eye-slash" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Konfirmasi Kata Sandi</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="password" id="password_confirmation" 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition"
                                       placeholder="Ketik ulang password" required>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <input type="checkbox" id="terms" class="mt-1 rounded border-gray-300 text-red-600 focus:ring-red-500" required>
                            <label for="terms" class="ml-2 text-sm text-gray-600">
                                Saya menyetujui <a href="#" class="text-red-600 hover:underline">Syarat & Ketentuan</a> dan 
                                <a href="#" class="text-red-600 hover:underline">Kebijakan Privasi</a>
                            </label>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition duration-300 transform hover:scale-[1.01]">
                            <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                        </button>
                    </form>
                    
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-3 bg-white text-gray-500">Atau daftar dengan</span>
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
                </div>
            </div>
        </div>
    </div>
    
    <script>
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
        
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                alert('Konfirmasi kata sandi tidak cocok!');
                return;
            }
            
            if (password.length < 6) {
                alert('Kata sandi minimal 6 karakter!');
                return;
            }
            
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
            submitBtn.disabled = true;
            
            try {
                const response = await axios.post('/api/register', {
                    name: document.getElementById('name').value,
                    email: document.getElementById('email').value,
                    password: password
                });
                
                if (response.data.success) {
                    alert('Pendaftaran berhasil! Silakan login.');
                    window.location.href = '/login';
                } else {
                    alert(response.data.message);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            } catch (error) {
                alert('Pendaftaran gagal! Email mungkin sudah terdaftar.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>