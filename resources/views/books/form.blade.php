@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ url('/admin/books') }}" class="inline-flex items-center gap-2 text-red-600 hover:text-red-700 mb-4 transition group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
                <span>Kembali ke Manajemen Buku</span>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $book && is_array($book) ? 'Edit Buku' : 'Tambah Buku Baru' }}</h1>
                <p class="text-gray-500 text-sm mt-1">{{ $book && is_array($book) ? 'Ubah informasi buku yang tersedia' : 'Masukkan data buku baru ke toko' }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-book text-red-500"></i>
                    Informasi Buku
                </h2>
            </div>
            
            <div class="p-6">
                <form id="bookForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="bookId" value="{{ $book && is_array($book) ? ($book['id'] ?? '') : '' }}">
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-5">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Judul Buku <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <i class="fas fa-heading absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="text" id="title" 
                                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                           value="{{ $book && is_array($book) ? ($book['title'] ?? '') : '' }}" 
                                           placeholder="Masukkan judul buku" required>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">ISBN <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <i class="fas fa-barcode absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="text" id="isbn" 
                                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                           value="{{ $book && is_array($book) ? ($book['isbn'] ?? '') : '' }}" 
                                           placeholder="Masukkan ISBN" required>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Kategori <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <i class="fas fa-tags absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <select id="category_id" class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 bg-white" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category['id'] }}" {{ ($book && is_array($book) && isset($book['category_id']) && $book['category_id'] == $category['id']) ? 'selected' : '' }}>
                                            {{ $category['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Penerbit <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <i class="fas fa-building absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <select id="publisher_id" class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 bg-white" required>
                                        <option value="">Pilih Penerbit</option>
                                        @foreach($publishers as $publisher)
                                        <option value="{{ $publisher['id'] }}" {{ ($book && is_array($book) && isset($book['publisher_id']) && $book['publisher_id'] == $publisher['id']) ? 'selected' : '' }}>
                                            {{ $publisher['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Column -->
                        <div class="space-y-5">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Harga <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <i class="fas fa-rupiah-sign absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="number" id="price" 
                                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                           value="{{ $book && is_array($book) ? ($book['price'] ?? '') : '' }}" 
                                           placeholder="Masukkan harga" required>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Stok <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <i class="fas fa-boxes absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="number" id="stock" 
                                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                           value="{{ $book && is_array($book) ? ($book['stock'] ?? '') : '' }}" 
                                           placeholder="Masukkan jumlah stok" required>
                                </div>
                            </div>
                            
                            <!-- Upload Cover -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Cover Buku</label>
                                <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-red-400 transition cursor-pointer" id="uploadArea">
                                    <input type="file" id="cover_image" name="cover_image" accept="image/*" class="hidden" onchange="previewImage(this)">
                                    <div id="uploadPlaceholder">
                                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                        <p class="text-gray-500">Klik atau drag & drop untuk upload</p>
                                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, GIF (Max 2MB)</p>
                                    </div>
                                    <div id="imagePreview" class="hidden mt-4">
                                        <img id="previewImg" src="" alt="Preview" class="mx-auto max-h-40 rounded-lg shadow-md">
                                        <button type="button" onclick="removeImage()" class="mt-2 text-red-600 text-sm hover:text-red-700">Hapus gambar</button>
                                    </div>
                                </div>
                                @if(isset($book) && is_array($book) && $book['cover_image'])
                                <div id="existingImage" class="mt-3 p-3 bg-gray-50 rounded-lg">
                                    <p class="text-sm text-gray-600 mb-2">Cover saat ini:</p>
                                    <img src="http://localhost:8000/uploads/{{ $book['cover_image'] }}" alt="Current Cover" class="h-24 object-contain rounded border">
                                    <button type="button" onclick="markForDelete()" class="mt-2 text-red-600 text-sm hover:text-red-700">Hapus cover ini</button>
                                    <input type="hidden" id="delete_cover" name="delete_cover" value="0">
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="mt-6">
                        <label class="block text-gray-700 font-semibold mb-2">Deskripsi Buku</label>
                        <div class="relative">
                            <i class="fas fa-align-left absolute left-3 top-3 text-gray-400 text-sm"></i>
                            <textarea id="description" rows="5" 
                                      class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                      placeholder="Masukkan deskripsi buku">{{ $book && is_array($book) ? ($book['description'] ?? '') : '' }}</textarea>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-3 mt-8 pt-4 border-t border-gray-100">
                        <button type="submit" id="submitBtn" 
                                class="flex-1 bg-gradient-to-r from-red-600 to-red-700 text-white py-3 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 transition shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i>
                            <span>{{ $book && is_array($book) ? 'Update Buku' : 'Simpan Buku' }}</span>
                        </button>
                        <a href="{{ url('/admin/books') }}" 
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
// Image preview function
function previewImage(input) {
    const preview = document.getElementById('previewImg');
    const previewDiv = document.getElementById('imagePreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    const existingImage = document.getElementById('existingImage');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewDiv.classList.remove('hidden');
            placeholder.classList.add('hidden');
            if (existingImage) existingImage.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    const fileInput = document.getElementById('cover_image');
    const previewDiv = document.getElementById('imagePreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    const existingImage = document.getElementById('existingImage');
    
    fileInput.value = '';
    previewDiv.classList.add('hidden');
    placeholder.classList.remove('hidden');
    if (existingImage && existingImage.style.display === 'none') {
        existingImage.style.display = 'block';
    }
}

function markForDelete() {
    const deleteCover = document.getElementById('delete_cover');
    const existingImage = document.getElementById('existingImage');
    if (deleteCover) deleteCover.value = '1';
    if (existingImage) existingImage.style.display = 'none';
}

// Upload area click handler
document.getElementById('uploadArea')?.addEventListener('click', () => {
    document.getElementById('cover_image').click();
});

// Drag & drop functionality
const uploadArea = document.getElementById('uploadArea');
uploadArea?.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.classList.add('border-red-400', 'bg-red-50');
});

uploadArea?.addEventListener('dragleave', () => {
    uploadArea.classList.remove('border-red-400', 'bg-red-50');
});

uploadArea?.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('border-red-400', 'bg-red-50');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const fileInput = document.getElementById('cover_image');
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        fileInput.files = dataTransfer.files;
        previewImage(fileInput);
    } else {
        showNotification('File harus berupa gambar', 'error');
    }
});

// Submit form
document.getElementById('bookForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const bookId = document.getElementById('bookId').value;
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    
    const formData = new FormData();
    formData.append('title', document.getElementById('title').value);
    formData.append('isbn', document.getElementById('isbn').value);
    formData.append('category_id', document.getElementById('category_id').value);
    formData.append('publisher_id', document.getElementById('publisher_id').value);
    formData.append('price', document.getElementById('price').value);
    formData.append('stock', document.getElementById('stock').value);
    formData.append('description', document.getElementById('description').value);
    
    const coverFile = document.getElementById('cover_image').files[0];
    if (coverFile) {
        formData.append('cover_image', coverFile);
    }
    
    const deleteCover = document.getElementById('delete_cover')?.value;
    if (deleteCover === '1') {
        formData.append('delete_cover', '1');
    }
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
    submitBtn.disabled = true;
    
    try {
        let response;
        if (bookId) {
            formData.append('_method', 'PUT');
            response = await axios.post(`/api/books/${bookId}`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        } else {
            response = await axios.post('/api/books', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
        }
        
        if (response.data.success) {
            showNotification(bookId ? 'Buku berhasil diupdate' : 'Buku berhasil ditambahkan', 'success');
            setTimeout(() => window.location.href = '/admin/books', 1500);
        } else {
            showNotification(response.data.message || 'Gagal menyimpan buku', 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    } catch (error) {
        console.error('Error:', error);
        const message = error.response?.data?.message || 'Terjadi kesalahan saat menyimpan buku';
        showNotification(message, 'error');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

function showNotification(message, type = 'success') {
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500'
    };
    const div = document.createElement('div');
    div.className = `fixed top-20 right-4 z-50 px-4 py-2.5 rounded-lg text-white text-sm ${colors[type]} shadow-lg`;
    div.innerHTML = message;
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}
</script>
@endsection