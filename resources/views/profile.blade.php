@extends('layouts.app')

@php
    $user = session('user');
    $profilePhoto = $user['profile_photo'] ?? session('profile_photo', '');
    $coverPhoto = $user['cover_photo'] ?? session('cover_photo', '');
@endphp

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-user-circle text-red-500 text-3xl"></i>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Profil Saya</h1>
            </div>
            <p class="text-gray-500 text-sm">Kelola dan lihat informasi akun Anda</p>
        </div>

        <!-- Main Profile Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Cover Photo / Header dengan Upload -->
            <div class="relative group">
                <div class="h-48 bg-gradient-to-r from-red-600 to-red-800 relative overflow-hidden" id="coverContainer">
                    @if($coverPhoto && file_exists(public_path('uploads/covers/' . $coverPhoto)))
                        <img src="{{ asset('uploads/covers/' . $coverPhoto) }}" id="coverImage" class="w-full h-full object-cover">
                    @else
                        <div id="coverImage" class="w-full h-full bg-gradient-to-r from-red-600 to-red-800"></div>
                    @endif
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <label class="cursor-pointer bg-white/90 backdrop-blur text-gray-800 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white transition">
                            <i class="fas fa-camera mr-2"></i> Ganti Cover
                            <input type="file" id="coverInput" accept="image/*" class="hidden" onchange="uploadCover(this)">
                        </label>
                    </div>
                </div>
                
                <!-- Avatar -->
                <div class="absolute -bottom-12 left-8">
                    <div class="relative group">
                        <div class="w-28 h-28 bg-white rounded-2xl flex items-center justify-center shadow-lg overflow-hidden border-4 border-white">
                            @if($profilePhoto && file_exists(public_path('uploads/profiles/' . $profilePhoto)))
                                <img src="{{ asset('uploads/profiles/' . $profilePhoto) }}" id="profileImage" class="w-full h-full object-cover">
                            @else
                                <div id="profileImage" class="w-full h-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center">
                                    <i class="fas fa-user text-4xl text-white"></i>
                                </div>
                            @endif
                        </div>
                        <label class="absolute bottom-0 right-0 bg-white rounded-full p-1.5 shadow-md hover:bg-gray-100 transition cursor-pointer">
                            <i class="fas fa-camera text-xs text-gray-600"></i>
                            <input type="file" id="avatarInput" accept="image/*" class="hidden" onchange="uploadAvatar(this)">
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Profile Info -->
            <div class="pt-16 pb-6 px-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">{{ $user['name'] ?? 'User' }}</h2>
                        <div class="flex items-center gap-2 mt-1">
                            @php
                                $roleLabels = [
                                    'admin' => 'Administrator',
                                    'cashier' => 'Kasir',
                                    'customer' => 'Pelanggan'
                                ];
                                $roleColors = [
                                    'admin' => 'bg-purple-100 text-purple-700',
                                    'cashier' => 'bg-blue-100 text-blue-700',
                                    'customer' => 'bg-green-100 text-green-700'
                                ];
                            @endphp
                            <span class="px-2.5 py-1 text-xs rounded-full {{ $roleColors[$user['role']] ?? 'bg-gray-100 text-gray-700' }}">
                                <i class="fas {{ $user['role'] == 'admin' ? 'fa-shield-alt' : ($user['role'] == 'cashier' ? 'fa-user-tie' : 'fa-user') }} mr-1"></i>
                                {{ $roleLabels[$user['role']] ?? $user['role'] }}
                            </span>
                            <span class="text-gray-400 text-xs">• Member sejak {{ date('M Y', strtotime($user['created_at'] ?? 'now')) }}</span>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="editProfile()" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition text-sm font-medium">
                            <i class="fas fa-edit"></i>
                            <span>Edit Profil</span>
                        </button>
                        <button onclick="changePassword()" class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition text-sm font-medium">
                            <i class="fas fa-key"></i>
                            <span>Ganti Password</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8">
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Pesanan</p>
                        <p class="text-2xl font-bold text-gray-800" id="totalOrders">0</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-blue-600"></i>
                    </div>
                </div>
                <a href="{{ url('/orders') }}" class="text-sm text-red-600 mt-3 inline-block hover:underline">Lihat Detail →</a>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Belanja</p>
                        <p class="text-2xl font-bold text-red-600" id="totalSpending">Rp 0</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Wishlist</p>
                        <p class="text-2xl font-bold text-gray-800" id="wishlistCount">0</p>
                    </div>
                    <div class="w-10 h-10 bg-pink-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-heart text-pink-600"></i>
                    </div>
                </div>
                <a href="{{ url('/wishlist') }}" class="text-sm text-red-600 mt-3 inline-block hover:underline">Lihat Wishlist →</a>
            </div>
        </div>

        <!-- Detailed Information Cards -->
        <div class="grid md:grid-cols-2 gap-6 mt-8">
            <!-- Personal Information -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                <div class="border-b border-gray-100 px-5 py-3 bg-gradient-to-r from-gray-50 to-white">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-id-card text-red-500"></i>
                        Informasi Pribadi
                    </h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex items-start">
                        <div class="w-8 text-gray-400 mt-0.5">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-400">Nama Lengkap</p>
                            <p class="text-gray-800 font-medium">{{ $user['name'] ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 text-gray-400 mt-0.5">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-400">Alamat Email</p>
                            <p class="text-gray-800 font-medium">{{ $user['email'] ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 text-gray-400 mt-0.5">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-400">Nomor Telepon</p>
                            <p class="text-gray-800 font-medium" id="userPhone">-</p>
                            <button onclick="addPhone()" class="text-xs text-red-600 mt-1 hover:underline">Tambah nomor telepon</button>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 text-gray-400 mt-0.5">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-400">Alamat</p>
                            <p class="text-gray-800 font-medium" id="userAddress">-</p>
                            <button onclick="addAddress()" class="text-xs text-red-600 mt-1 hover:underline">Tambah alamat</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Information -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                <div class="border-b border-gray-100 px-5 py-3 bg-gradient-to-r from-gray-50 to-white">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-shield-alt text-red-500"></i>
                        Keamanan Akun
                    </h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check-circle text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">Status Verifikasi</p>
                                <p class="text-xs text-gray-500">Email terverifikasi</p>
                            </div>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Terverifikasi</span>
                    </div>
                    <div class="pt-3 border-t border-gray-100">
                        <button onclick="changePassword()" class="w-full flex items-center justify-between text-red-600 hover:text-red-700 transition">
                            <span class="text-sm font-medium">Ganti Password</span>
                            <i class="fas fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 mt-6">
            <div class="border-b border-gray-100 px-5 py-3 bg-gradient-to-r from-gray-50 to-white">
                <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-clock text-red-500"></i>
                    Aktivitas Terbaru
                </h3>
            </div>
            <div class="p-5">
                <div id="recentActivities" class="space-y-3">
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-spinner fa-spin mr-2"></i> Memuat aktivitas...
                    </div>
                </div>
            </div>
        </div>

        <!-- Logout Button -->
        <div class="mt-8 text-center">
            <form action="{{ url('/logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition font-medium">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar dari Akun</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
// Upload Avatar
async function uploadAvatar(input) {
    if (input.files && input.files[0]) {
        const formData = new FormData();
        formData.append('avatar', input.files[0]);
        
        showNotification('Mengupload foto profil...', 'info');
        
        try {
            const response = await axios.post('/api/upload-avatar', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
            
            if (response.data.success) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const profileDiv = document.getElementById('profileImage');
                    profileDiv.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                };
                reader.readAsDataURL(input.files[0]);
                showNotification('Foto profil berhasil diupdate', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showNotification(response.data.message || 'Gagal upload foto', 'error');
            }
        } catch (error) {
            console.error('Upload error:', error);
            showNotification('Gagal upload foto: ' + (error.response?.data?.message || 'Unknown error'), 'error');
        }
    }
}

// Upload Cover
async function uploadCover(input) {
    if (input.files && input.files[0]) {
        const formData = new FormData();
        formData.append('cover', input.files[0]);
        
        showNotification('Mengupload foto cover...', 'info');
        
        try {
            const response = await axios.post('/api/upload-cover', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
            
            if (response.data.success) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const coverDiv = document.getElementById('coverImage');
                    coverDiv.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                };
                reader.readAsDataURL(input.files[0]);
                showNotification('Foto cover berhasil diupdate', 'success');
            } else {
                showNotification(response.data.message || 'Gagal upload cover', 'error');
            }
        } catch (error) {
            console.error('Upload error:', error);
            showNotification('Gagal upload cover: ' + (error.response?.data?.message || 'Unknown error'), 'error');
        }
    }
}

// Load stats
async function loadStats() {
    try {
        const response = await axios.get('/api/transactions');
        if (response.data.success) {
            const transactions = response.data.data || [];
            const userEmail = "{{ $user['email'] ?? '' }}";
            const userTransactions = transactions.filter(t => t.customer_email === userEmail || t.user_id == {{ $user['id'] ?? 0 }});
            
            const totalOrders = userTransactions.length;
            const totalSpending = userTransactions
                .filter(t => ['paid', 'berhasil'].includes(t.status))
                .reduce((sum, t) => sum + (t.total_amount || 0), 0);
            
            document.getElementById('totalOrders').textContent = totalOrders;
            document.getElementById('totalSpending').textContent = `Rp ${totalSpending.toLocaleString('id-ID')}`;
        }
    } catch (error) {
        console.error('Error loading stats:', error);
    }
    
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    document.getElementById('wishlistCount').textContent = wishlist.length;
}

// Load recent activities
async function loadRecentActivities() {
    try {
        const response = await axios.get('/api/transactions');
        if (response.data.success) {
            const transactions = response.data.data || [];
            const userEmail = "{{ $user['email'] ?? '' }}";
            const userTransactions = transactions.filter(t => t.customer_email === userEmail || t.user_id == {{ $user['id'] ?? 0 }});
            const recent = userTransactions.slice(0, 5);
            
            const container = document.getElementById('recentActivities');
            if (recent.length === 0) {
                container.innerHTML = '<div class="text-center py-8 text-gray-400"><i class="fas fa-inbox"></i><p class="mt-2">Belum ada aktivitas</p></div>';
                return;
            }
            
            const statusText = { pending: 'Menunggu Pembayaran', paid: 'Dibayar', berhasil: 'Berhasil', cancelled: 'Dibatalkan' };
            const statusIcons = { pending: 'fa-clock', paid: 'fa-check-circle', berhasil: 'fa-flag-checkered', cancelled: 'fa-times-circle' };
            const statusColors = { pending: 'text-yellow-600', paid: 'text-green-600', berhasil: 'text-emerald-600', cancelled: 'text-red-600' };
            
            container.innerHTML = recent.map(t => `
                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                            <i class="fas ${statusIcons[t.status]} ${statusColors[t.status]} text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Pesanan ${t.invoice_number}</p>
                            <p class="text-xs text-gray-400">${new Date(t.created_at).toLocaleDateString('id-ID')}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-red-600">Rp ${new Intl.NumberFormat('id-ID').format(t.total_amount)}</p>
                        <p class="text-xs ${statusColors[t.status]}">${statusText[t.status]}</p>
                    </div>
                </div>
            `).join('');
        }
    } catch (error) {
        console.error('Error loading activities:', error);
        document.getElementById('recentActivities').innerHTML = '<div class="text-center py-8 text-gray-400">Gagal memuat aktivitas</div>';
    }
}

function editProfile() {
    showNotification('Fitur edit profil sedang dalam pengembangan', 'info');
}

function changePassword() {
    showNotification('Fitur ganti password sedang dalam pengembangan', 'info');
}

function addPhone() {
    showNotification('Fitur tambah nomor telepon sedang dalam pengembangan', 'info');
}

function addAddress() {
    showNotification('Fitur tambah alamat sedang dalam pengembangan', 'info');
}

function showNotification(message, type = 'success') {
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500'
    };
    const div = document.createElement('div');
    div.className = `fixed top-20 right-4 z-50 px-4 py-2.5 rounded-lg text-white text-sm ${colors[type]} shadow-lg`;
    div.innerHTML = message;
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}

// Load data
loadStats();
loadRecentActivities();
</script>
@endsection