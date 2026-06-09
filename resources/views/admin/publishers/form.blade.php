@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-3xl">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ url('/admin/publishers') }}" class="inline-flex items-center gap-2 text-red-600 hover:text-red-700 mb-4 transition group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
                <span>Kembali ke Daftar Penerbit</span>
            </a>
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-building text-red-500 text-2xl"></i>
                    <h1 class="text-3xl font-bold text-gray-800">{{ $publisher ? 'Edit Penerbit' : 'Tambah Penerbit Baru' }}</h1>
                </div>
                <p class="text-gray-500 text-sm mt-1">{{ $publisher ? 'Ubah informasi penerbit yang tersedia' : 'Masukkan data penerbit baru' }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-info-circle text-red-500"></i>
                    Informasi Penerbit
                </h2>
            </div>
            
            <div class="p-6">
                <form id="publisherForm">
                    @csrf
                    <input type="hidden" id="publisherId" value="{{ $publisher['id'] ?? '' }}">
                    
                    <div class="space-y-5">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Nama Penerbit <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <i class="fas fa-building absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" id="name" 
                                       class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                       value="{{ $publisher['name'] ?? '' }}" 
                                       placeholder="Masukkan nama penerbit" required>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Alamat</label>
                            <div class="relative">
                                <i class="fas fa-map-marker-alt absolute left-3 top-3 text-gray-400 text-sm"></i>
                                <textarea id="address" rows="3" 
                                          class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                          placeholder="Masukkan alamat penerbit">{{ $publisher['address'] ?? '' }}</textarea>
                            </div>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Nomor Telepon</label>
                                <div class="relative">
                                    <i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="tel" id="phone" 
                                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                           value="{{ $publisher['phone'] ?? '' }}" 
                                           placeholder="Contoh: 0211234567">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="email" id="email" 
                                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                           value="{{ $publisher['email'] ?? '' }}" 
                                           placeholder="contoh@email.com">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-3 mt-8 pt-4 border-t border-gray-100">
                        <button type="submit" id="submitBtn" 
                                class="flex-1 bg-gradient-to-r from-red-600 to-red-700 text-white py-3 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 transition shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i>
                            <span>{{ $publisher ? 'Update Penerbit' : 'Simpan Penerbit' }}</span>
                        </button>
                        <a href="{{ url('/admin/publishers') }}" 
                           class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition flex items-center gap-2">
                            <i class="fas fa-times"></i>
                            <span>Batal</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('publisherForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const publisherId = document.getElementById('publisherId').value;
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    
    const data = {
        name: document.getElementById('name').value,
        address: document.getElementById('address').value,
        phone: document.getElementById('phone').value,
        email: document.getElementById('email').value
    };
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
    submitBtn.disabled = true;
    
    try {
        let response;
        if (publisherId) {
            response = await axios.put(`/api/publishers/${publisherId}`, data);
        } else {
            response = await axios.post('/api/publishers', data);
        }
        
        if (response.data.success) {
            showNotification(publisherId ? 'Penerbit berhasil diupdate' : 'Penerbit berhasil ditambahkan', 'success');
            setTimeout(() => window.location.href = '/admin/publishers', 1500);
        } else {
            showNotification(response.data.message || 'Gagal menyimpan penerbit', 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    } catch (error) {
        console.error('Error:', error);
        const message = error.response?.data?.message || 'Terjadi kesalahan saat menyimpan penerbit';
        showNotification(message, 'error');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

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
</script>
@endsection