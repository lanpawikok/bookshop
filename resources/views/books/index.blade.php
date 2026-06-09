@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-book text-red-500 text-2xl"></i>
                    <h1 class="text-3xl font-bold text-gray-800">Manajemen Buku</h1>
                </div>
                <p class="text-gray-500 text-sm">Kelola semua buku yang tersedia di toko</p>
            </div>
            <a href="{{ url('/admin/books/create') }}" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600 to-red-700 text-white px-5 py-2.5 rounded-xl hover:from-red-700 hover:to-red-800 transition shadow-md hover:shadow-lg">
                <i class="fas fa-plus"></i>
                <span>Tambah Buku</span>
            </a>
        </div>

        <!-- Stats Cards -->
        @php
            $totalBooks = count($books);
            $totalStock = array_sum(array_column($books, 'stock'));
            $lowStockBooks = count(array_filter($books, fn($b) => $b['stock'] < 5 && $b['stock'] > 0));
            $outOfStock = count(array_filter($books, fn($b) => $b['stock'] == 0));
        @endphp
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Buku</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalBooks }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-book text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Stok</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalStock }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-boxes text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Stok Menipis</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $lowStockBooks }}</p>
                    </div>
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Stok Habis</p>
                        <p class="text-2xl font-bold text-red-600">{{ $outOfStock }}</p>
                    </div>
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-times-circle text-red-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" id="searchInput" placeholder="Cari judul buku, ISBN, atau penerbit..." 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition">
                </div>
                <div class="flex gap-3">
                    <select id="categoryFilter" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 bg-white">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories ?? [] as $category)
                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                        @endforeach
                    </select>
                    <select id="stockFilter" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 bg-white">
                        <option value="all">Semua Stok</option>
                        <option value="in stock">Tersedia</option>
                        <option value="low">Stok Menipis (&lt;5)</option>
                        <option value="out">Stok Habis</option>
                    </select>
                    <button id="resetFilter" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition">
                        <i class="fas fa-undo-alt"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Books Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" id="booksTable">
                    <thead class="bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Cover</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Judul Buku</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ISBN</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Penerbit</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Stok</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($books as $book)
                        <tr class="hover:bg-gray-50 transition book-row" 
                            data-title="{{ strtolower($book['title']) }}"
                            data-isbn="{{ $book['isbn'] }}"
                            data-category="{{ $book['category_name'] ?? '' }}"
                            data-publisher="{{ $book['publisher_name'] ?? '' }}"
                            data-stock="{{ $book['stock'] }}">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">{{ $book['id'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($book['cover_image'])
                                    <div class="w-12 h-16 bg-gray-100 rounded-lg overflow-hidden shadow-sm">
                                        <img src="http://localhost:8000/uploads/{{ $book['cover_image'] }}" alt="Cover" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="w-12 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-book text-gray-400 text-xl"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                                <div class="max-w-xs">
                                    {{ Str::limit($book['title'], 50) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">{{ $book['isbn'] ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                    {{ $book['category_name'] ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $book['publisher_name'] ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-bold text-red-600">Rp {{ number_format($book['price'], 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($book['stock'] > 10)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                        <i class="fas fa-check-circle text-[10px]"></i> {{ $book['stock'] }}
                                    </span>
                                @elseif($book['stock'] > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                        <i class="fas fa-exclamation-circle text-[10px]"></i> {{ $book['stock'] }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                        <i class="fas fa-times-circle text-[10px]"></i> Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ url('/admin/books/' . $book['id'] . '/edit') }}" 
                                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition text-sm">
                                        <i class="fas fa-edit text-xs"></i>
                                        <span>Edit</span>
                                    </a>
                                    <button onclick="deleteBook({{ $book['id'] }})" 
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-sm">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-book-open text-3xl text-gray-400"></i>
                                    </div>
                                    <p class="text-gray-500 text-lg">Belum ada buku tersedia</p>
                                    <p class="text-gray-400 text-sm mt-1">Silakan tambah buku baru</p>
                                    <a href="{{ url('/admin/books/create') }}" class="mt-4 inline-flex items-center gap-2 bg-red-600 text-white px-5 py-2.5 rounded-xl hover:bg-red-700 transition">
                                        <i class="fas fa-plus"></i>
                                        <span>Tambah Buku Sekarang</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Placeholder -->
            @if(count($books) > 0)
            <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">Menampilkan <span id="visibleCount">{{ count($books) }}</span> dari <span id="totalCount">{{ count($books) }}</span> buku</p>
                    <div class="flex gap-2">
                        <button id="prevPage" class="px-3 py-1 bg-white border border-gray-300 rounded-lg text-sm hover:bg-gray-50 transition disabled:opacity-50" disabled>
                            <i class="fas fa-chevron-left text-xs"></i>
                        </button>
                        <span id="pageInfo" class="px-3 py-1 text-sm text-gray-600">Halaman 1</span>
                        <button id="nextPage" class="px-3 py-1 bg-white border border-gray-300 rounded-lg text-sm hover:bg-gray-50 transition disabled:opacity-50" disabled>
                            <i class="fas fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
// Search and Filter functionality
const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const stockFilter = document.getElementById('stockFilter');
const resetBtn = document.getElementById('resetFilter');
const rows = document.querySelectorAll('.book-row');
const visibleCountSpan = document.getElementById('visibleCount');
const totalCountSpan = document.getElementById('totalCount');

function filterBooks() {
    const searchTerm = searchInput?.value.toLowerCase() || '';
    const category = categoryFilter?.value || 'all';
    const stock = stockFilter?.value || 'all';
    let visible = 0;
    
    rows.forEach(row => {
        const title = row.dataset.title || '';
        const isbn = row.dataset.isbn || '';
        const publisher = row.dataset.publisher || '';
        const rowCategory = row.dataset.category || '';
        const rowStock = parseInt(row.dataset.stock);
        
        let matchesSearch = title.includes(searchTerm) || isbn.includes(searchTerm) || publisher.includes(searchTerm);
        let matchesCategory = category === 'all' || rowCategory === category;
        let matchesStock = true;
        
        if (stock === 'in stock') matchesStock = rowStock > 0;
        else if (stock === 'low') matchesStock = rowStock > 0 && rowStock < 5;
        else if (stock === 'out') matchesStock = rowStock === 0;
        
        if (matchesSearch && matchesCategory && matchesStock) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });
    
    if (visibleCountSpan) visibleCountSpan.textContent = visible;
    if (totalCountSpan && totalCountSpan.textContent !== visible.toString()) {
        // Update pagination if needed
    }
}

searchInput?.addEventListener('keyup', filterBooks);
categoryFilter?.addEventListener('change', filterBooks);
stockFilter?.addEventListener('change', filterBooks);
resetBtn?.addEventListener('click', () => {
    if (searchInput) searchInput.value = '';
    if (categoryFilter) categoryFilter.value = 'all';
    if (stockFilter) stockFilter.value = 'all';
    filterBooks();
});

async function deleteBook(id) {
    if (confirm('Yakin ingin menghapus buku ini? Tindakan ini tidak dapat dibatalkan.')) {
        try {
            const response = await axios.delete(`/api/books/${id}`);
            if (response.data.success) {
                showNotification('Buku berhasil dihapus', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showNotification('Gagal menghapus buku', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan saat menghapus buku', 'error');
        }
    }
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
    setTimeout(() => div.remove(), 2500);
}

// Initialize filter
filterBooks();
</script>
@endpush
@endsection