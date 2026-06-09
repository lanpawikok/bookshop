@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <i class="fas fa-shopping-cart text-red-500 text-2xl"></i>
                    <h1 class="text-3xl font-bold text-gray-800">Daftar Transaksi</h1>
                </div>
                <p class="text-gray-500 text-sm">Kelola semua transaksi pembelian</p>
            </div>
            <div class="flex gap-3">
                <button id="exportExcel" class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700 transition shadow-sm">
                    <i class="fas fa-file-excel"></i>
                    <span>Export Excel</span>
                </button>
                <button id="exportPdf" class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded-xl hover:bg-red-700 transition shadow-sm">
                    <i class="fas fa-file-pdf"></i>
                    <span>Export PDF</span>
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        @php
            $totalTransactions = count($transactions);
            $totalRevenue = array_sum(array_column($transactions, 'total_amount'));
            $pendingCount = count(array_filter($transactions, fn($t) => $t['status'] == 'pending'));
            $paidCount = count(array_filter($transactions, fn($t) => $t['status'] == 'paid'));
            $berhasilCount = count(array_filter($transactions, fn($t) => $t['status'] == 'berhasil'));
            $cancelledCount = count(array_filter($transactions, fn($t) => $t['status'] == 'cancelled'));
        @endphp
        
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Transaksi</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalTransactions }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-receipt text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Pendapatan</p>
                        <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Menunggu</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $pendingCount }}</p>
                    </div>
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Dibayar</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $paidCount }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-credit-card text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Berhasil</p>
                        <p class="text-2xl font-bold text-emerald-600">{{ $berhasilCount }}</p>
                    </div>
                    <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-flag-checkered text-emerald-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Dibatalkan</p>
                        <p class="text-2xl font-bold text-red-600">{{ $cancelledCount }}</p>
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
                    <input type="text" id="searchInput" placeholder="Cari invoice atau customer..." 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition">
                </div>
                <div class="flex gap-3">
                    <select id="statusFilter" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 bg-white">
                        <option value="all">Semua Status</option>
                        <option value="pending">Menunggu Pembayaran</option>
                        <option value="paid">Dibayar</option>
                        <option value="berhasil">Berhasil</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                    <input type="date" id="dateFilter" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500">
                    <button id="resetFilter" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition">
                        <i class="fas fa-undo-alt"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" id="transactionsTable">
                    <thead class="bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Invoice</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($transactions as $transaction)
                        <tr class="hover:bg-gray-50 transition transaction-row" 
                            data-invoice="{{ strtolower($transaction['invoice_number']) }}"
                            data-customer="{{ strtolower($transaction['customer_name'] ?? '') }}"
                            data-status="{{ $transaction['status'] }}"
                            data-date="{{ date('Y-m-d', strtotime($transaction['created_at'])) }}">
                            <td class="px-6 py-4 text-sm font-mono font-medium text-gray-900">
                                <span class="bg-gray-100 px-2 py-1 rounded text-xs">{{ $transaction['invoice_number'] }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-blue-600 text-xs"></i>
                                    </div>
                                    {{ $transaction['customer_name'] ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <div class="flex items-center gap-1">
                                    <i class="far fa-calendar-alt text-gray-400"></i>
                                    {{ date('d M Y H:i', strtotime($transaction['created_at'])) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-red-600">
                                Rp {{ number_format($transaction['total_amount'], 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'paid' => 'bg-blue-100 text-blue-800',
                                        'berhasil' => 'bg-emerald-100 text-emerald-800',
                                        'cancelled' => 'bg-red-100 text-red-800'
                                    ];
                                    $statusText = [
                                        'pending' => 'Menunggu Pembayaran',
                                        'paid' => 'Dibayar',
                                        'berhasil' => 'Berhasil',
                                        'cancelled' => 'Dibatalkan'
                                    ];
                                    $statusIcons = [
                                        'pending' => 'fa-clock',
                                        'paid' => 'fa-credit-card',
                                        'berhasil' => 'fa-flag-checkered',
                                        'cancelled' => 'fa-times-circle'
                                    ];
                                @endphp
                                <span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full {{ $statusColors[$transaction['status']] ?? 'bg-gray-100' }}">
                                    <i class="fas {{ $statusIcons[$transaction['status']] ?? 'fa-info-circle' }} text-[10px]"></i>
                                    {{ $statusText[$transaction['status']] ?? $transaction['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ url('/admin/transactions/' . $transaction['id']) }}" 
                                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition text-sm">
                                        <i class="fas fa-eye text-xs"></i>
                                        <span>Detail</span>
                                    </a>
                                    
                                    @if($transaction['status'] == 'pending')
                                    <button onclick="updateStatus({{ $transaction['id'] }}, 'paid')" 
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition text-sm">
                                        <i class="fas fa-credit-card text-xs"></i>
                                        <span>Bayar</span>
                                    </button>
                                    <button onclick="updateStatus({{ $transaction['id'] }}, 'cancelled')" 
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-sm">
                                        <i class="fas fa-times-circle text-xs"></i>
                                        <span>Batal</span>
                                    </button>
                                    @elseif($transaction['status'] == 'paid')
                                    <button onclick="updateStatus({{ $transaction['id'] }}, 'berhasil')" 
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100 transition text-sm">
                                        <i class="fas fa-flag-checkered text-xs"></i>
                                        <span>Berhasil</span>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-receipt text-3xl text-gray-400"></i>
                                    </div>
                                    <p class="text-gray-500 text-lg">Belum ada transaksi</p>
                                    <p class="text-gray-400 text-sm mt-1">Transaksi akan muncul setelah customer checkout</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if(count($transactions) > 0)
            <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">
                        Menampilkan <span id="visibleCount">{{ count($transactions) }}</span> dari <span id="totalCount">{{ count($transactions) }}</span> transaksi
                    </p>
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

<script>
// Filter functionality
const searchInput = document.getElementById('searchInput');
const statusFilter = document.getElementById('statusFilter');
const dateFilter = document.getElementById('dateFilter');
const resetBtn = document.getElementById('resetFilter');
const rows = document.querySelectorAll('.transaction-row');
const visibleCountSpan = document.getElementById('visibleCount');

function filterTransactions() {
    const searchTerm = searchInput?.value.toLowerCase() || '';
    const status = statusFilter?.value || 'all';
    const date = dateFilter?.value || '';
    let visible = 0;
    
    rows.forEach(row => {
        const invoice = row.dataset.invoice || '';
        const customer = row.dataset.customer || '';
        const rowStatus = row.dataset.status || '';
        const rowDate = row.dataset.date || '';
        
        let matchesSearch = invoice.includes(searchTerm) || customer.includes(searchTerm);
        let matchesStatus = status === 'all' || rowStatus === status;
        let matchesDate = !date || rowDate === date;
        
        if (matchesSearch && matchesStatus && matchesDate) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });
    
    if (visibleCountSpan) visibleCountSpan.textContent = visible;
}

searchInput?.addEventListener('keyup', filterTransactions);
statusFilter?.addEventListener('change', filterTransactions);
dateFilter?.addEventListener('change', filterTransactions);
resetBtn?.addEventListener('click', () => {
    if (searchInput) searchInput.value = '';
    if (statusFilter) statusFilter.value = 'all';
    if (dateFilter) dateFilter.value = '';
    filterTransactions();
});

// Export functions
document.getElementById('exportExcel')?.addEventListener('click', () => {
    window.location.href = '/api/export-excel';
    showNotification('Export Excel dimulai', 'success');
});

document.getElementById('exportPdf')?.addEventListener('click', () => {
    window.location.href = '/api/export-pdf';
    showNotification('Export PDF dimulai', 'success');
});

function updateStatus(transactionId, status) {
    let statusText = '';
    if (status === 'paid') statusText = 'dibayar';
    else if (status === 'berhasil') statusText = 'berhasil';
    else if (status === 'cancelled') statusText = 'dibatalkan';
    
    if (confirm(`Yakin ingin mengubah status transaksi ini menjadi ${statusText}?`)) {
        axios.put(`/api/transactions/${transactionId}/status`, { status: status })
            .then(response => {
                if (response.data.success) {
                    showNotification(`Status transaksi berhasil diubah menjadi ${statusText}`, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showNotification('Gagal mengubah status', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                let errorMsg = 'Terjadi kesalahan';
                if (error.response) {
                    errorMsg = error.response.data?.message || error.response.statusText;
                }
                showNotification(errorMsg, 'error');
            });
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
filterTransactions();
</script>
@endsection