@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="mb-6">
            <a href="{{ url('/admin/categories') }}" class="inline-flex items-center gap-2 text-red-600 hover:text-red-700 mb-4 transition group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
                <span>Kembali ke Daftar Kategori</span>
            </a>
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-tag text-red-500 text-2xl"></i>
                    <h1 class="text-3xl font-bold text-gray-800">{{ $category ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h1>
                </div>
                <p class="text-gray-500 text-sm mt-1">{{ $category ? 'Ubah informasi kategori' : 'Masukkan data kategori baru' }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-info-circle text-red-500"></i>
                    Informasi Kategori
                </h2>
            </div>
            
            <div class="p-6">
                <form id="categoryForm">
                    @csrf
                    <input type="hidden" id="categoryId" value="{{ $category['id'] ?? '' }}">
                    
                    <div class="space-y-5">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Nama Kategori <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <i class="fas fa-tag absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" id="name" 
                                       class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                       value="{{ $category['name'] ?? '' }}" 
                                       placeholder="Masukkan nama kategori" required>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                            <div class="relative">
                                <i class="fas fa-align-left absolute left-3 top-3 text-gray-400 text-sm"></i>
                                <textarea id="description" rows="4" 
                                          class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                          placeholder="Masukkan deskripsi kategori">{{ $category['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex gap-3 mt-8 pt-4 border-t border-gray-100">
                        <button type="submit" id="submitBtn" 
                                class="flex-1 bg-gradient-to-r from-red-600 to-red-700 text-white py-3 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 transition shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i>
                            <span>{{ $category ? 'Update Kategori' : 'Simpan Kategori' }}</span>
                        </button>
                        <a href="{{ url('/admin/categories') }}" 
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
document.getElementById('categoryForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const categoryId = document.getElementById('categoryId').value;
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    
    const data = {
        name: document.getElementById('name').value,
        description: document.getElementById('description').value
    };
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
    submitBtn.disabled = true;
    
    try {
        let response;
        if (categoryId) {
            response = await axios.put(`/api/categories/${categoryId}`, data);
        } else {
            response = await axios.post('/api/categories', data);
        }
        
        if (response.data.success) {
            showNotification(categoryId ? 'Kategori berhasil diupdate' : 'Kategori berhasil ditambahkan', 'success');
            setTimeout(() => window.location.href = '/admin/categories', 1500);
        } else {
            showNotification(response.data.message || 'Gagal menyimpan kategori', 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    } catch (error) {
        console.error('Error:', error);
        const message = error.response?.data?.message || 'Terjadi kesalahan saat menyimpan kategori';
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