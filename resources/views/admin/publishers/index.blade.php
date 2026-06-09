@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-building text-red-500 text-2xl"></i>
                    <h1 class="text-3xl font-bold text-gray-800">Kelola Penerbit</h1>
                </div>
                <p class="text-gray-500 text-sm">Kelola semua penerbit buku yang terdaftar</p>
            </div>
            <a href="{{ url('/admin/publishers/create') }}" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600 to-red-700 text-white px-5 py-2.5 rounded-xl hover:from-red-700 hover:to-red-800 transition shadow-md hover:shadow-lg">
                <i class="fas fa-plus"></i>
                <span>Tambah Penerbit</span>
            </a>
        </div>

        <!-- Stats Cards -->
        @php
            $totalPublishers = count($publishers);
            $publishersWithAddress = count(array_filter($publishers, fn($p) => !empty($p['address'])));
            $publishersWithPhone = count(array_filter($publishers, fn($p) => !empty($p['phone'])));
        @endphp
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Penerbit</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalPublishers }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-building text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Dengan Alamat</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $publishersWithAddress }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Dengan Kontak</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $publishersWithPhone }}</p>
                    </div>
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-phone text-yellow-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" id="searchInput" placeholder="Cari nama penerbit..." 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition">
                </div>
                <button id="resetFilter" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition">
                    <i class="fas fa-undo-alt mr-2"></i> Reset
                </button>
            </div>
        </div>

        <!-- Publishers Table -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" id="publishersTable">
                    <thead class="bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Penerbit</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Alamat</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Telepon</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($publishers as $publisher)
                        <tr class="hover:bg-gray-50 transition publisher-row" data-name="{{ strtolower($publisher['name']) }}">
                            <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ $publisher['id'] }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-building text-indigo-600 text-xs"></i>
                                    </div>
                                    <span class="font-semibold text-gray-800">{{ $publisher['name'] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                                <i class="fas fa-map-marker-alt text-gray-400 mr-1 text-xs"></i>
                                {{ $publisher['address'] ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                @if($publisher['phone'] ?? false)
                                    <i class="fas fa-phone text-green-500 mr-1 text-xs"></i>
                                    {{ $publisher['phone'] }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                @if($publisher['email'] ?? false)
                                    <i class="fas fa-envelope text-blue-500 mr-1 text-xs"></i>
                                    {{ $publisher['email'] }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ url('/admin/publishers/' . $publisher['id'] . '/edit') }}" 
                                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition text-sm">
                                        <i class="fas fa-edit text-xs"></i>
                                        <span>Edit</span>
                                    </a>
                                    <button onclick="deletePublisher({{ $publisher['id'] }})" 
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-sm">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-building text-3xl text-gray-400"></i>
                                    </div>
                                    <p class="text-gray-500 text-lg">Belum ada penerbit</p>
                                    <p class="text-gray-400 text-sm mt-1">Silakan tambah penerbit baru</p>
                                    <a href="{{ url('/admin/publishers/create') }}" class="mt-4 inline-flex items-center gap-2 bg-red-600 text-white px-5 py-2.5 rounded-xl hover:bg-red-700 transition">
                                        <i class="fas fa-plus"></i>
                                        <span>Tambah Penerbit Sekarang</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if(count($publishers) > 0)
            <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">
                        Menampilkan <span id="visibleCount">{{ count($publishers) }}</span> dari <span id="totalCount">{{ count($publishers) }}</span> penerbit
                    </p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
// Search functionality
const searchInput = document.getElementById('searchInput');
const resetBtn = document.getElementById('resetFilter');
const rows = document.querySelectorAll('.publisher-row');
const visibleCountSpan = document.getElementById('visibleCount');

function filterPublishers() {
    const searchTerm = searchInput?.value.toLowerCase() || '';
    let visible = 0;
    
    rows.forEach(row => {
        const name = row.dataset.name || '';
        if (name.includes(searchTerm)) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });
    
    if (visibleCountSpan) visibleCountSpan.textContent = visible;
}

searchInput?.addEventListener('keyup', filterPublishers);
resetBtn?.addEventListener('click', () => {
    if (searchInput) searchInput.value = '';
    filterPublishers();
});

async function deletePublisher(id) {
    if (confirm('Yakin ingin menghapus penerbit ini? Tindakan ini tidak dapat dibatalkan.')) {
        try {
            const response = await axios.delete(`/api/publishers/${id}`);
            if (response.data.success) {
                showNotification('Penerbit berhasil dihapus', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showNotification('Gagal menghapus penerbit', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan saat menghapus penerbit', 'error');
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
    setTimeout(() => div.remove(), 3000);
}

// Initialize filter
filterPublishers();
</script>
@endsection