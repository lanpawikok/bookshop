@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-history text-red-500 text-2xl"></i>
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Riwayat Pesanan</h1>
                    </div>
                    <p class="text-gray-500 text-sm">Daftar semua transaksi belanja Anda</p>
                </div>
                <div class="flex gap-3">
                    <a href="/#books" class="inline-flex items-center gap-2 bg-red-600 text-white px-5 py-2.5 rounded-xl hover:bg-red-700 transition shadow-md">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Belanja Lagi</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        @php
            $user = session('user');
            $totalOrders = count($transactions);
            $totalSpent = array_sum(array_column($transactions, 'total_amount'));
            $pendingOrders = count(array_filter($transactions, fn($t) => $t['status'] == 'pending'));
            $completedOrders = count(array_filter($transactions, fn($t) => in_array($t['status'], ['paid', 'berhasil'], true)));
        @endphp
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Pesanan</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalOrders }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Belanja</p>
                        <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Menunggu Pembayaran</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $pendingOrders }}</p>
                    </div>
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Selesai</p>
                        <p class="text-2xl font-bold text-green-600">{{ $completedOrders }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-6">
            <button class="filter-btn active px-4 py-2 rounded-lg text-sm font-medium bg-red-600 text-white shadow-sm" data-filter="all">Semua</button>
            <button class="filter-btn px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition" data-filter="pending">Menunggu Pembayaran</button>
            <button class="filter-btn px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition" data-filter="paid">Dibayar</button>
            <button class="filter-btn px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition" data-filter="berhasil">Berhasil</button>
            <button class="filter-btn px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition" data-filter="cancelled">Dibatalkan</button>
        </div>

        <!-- Orders List -->
        @if(count($transactions) > 0)
            <div class="space-y-4">
                @forelse($transactions as $transaction)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition order-card" data-status="{{ $transaction['status'] }}">
                    <div class="p-5">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-receipt text-gray-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">INVOICE</p>
                                    <p class="font-bold text-gray-800">{{ $transaction['invoice_number'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'paid' => 'bg-green-100 text-green-800',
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
                                        'paid' => 'fa-check-circle',
                                        'berhasil' => 'fa-flag-checkered',
                                        'cancelled' => 'fa-times-circle'
                                    ];
                                @endphp
                                <span class="px-3 py-1 text-xs rounded-full {{ $statusColors[$transaction['status']] ?? 'bg-gray-100' }} flex items-center gap-1">
                                    <i class="fas {{ $statusIcons[$transaction['status']] ?? 'fa-info-circle' }} text-xs"></i>
                                    {{ $statusText[$transaction['status']] ?? $transaction['status'] }}
                                </span>
                                <span class="text-sm text-gray-500 flex items-center gap-1">
                                    <i class="far fa-calendar-alt"></i>
                                    {{ date('d M Y H:i', strtotime($transaction['created_at'])) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex flex-wrap items-center justify-between gap-4 pt-3 border-t border-gray-100">
                            <div>
                                <p class="text-sm text-gray-500">Total Pembayaran</p>
                                <p class="text-2xl font-bold text-red-600">Rp {{ number_format($transaction['total_amount'], 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="{{ url('/orders/' . $transaction['id']) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                                    <i class="fas fa-eye"></i>
                                    <span>Detail Pesanan</span>
                                </a>
                                
                                @php
                                    $currentUser = session('user');
                                @endphp
                                
                                @if($currentUser && in_array($currentUser['role'], ['admin', 'cashier']) && $transaction['status'] == 'pending')
                                <button onclick="confirmPayment({{ $transaction['id'] }})" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-medium">
                                    <i class="fas fa-credit-card"></i>
                                    <span>Bayar Sekarang</span>
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-receipt text-4xl text-gray-400"></i>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Pesanan</h2>
                    <p class="text-gray-500 mb-6">Anda belum memiliki riwayat pesanan.</p>
                    <a href="{{ url('/#books') }}" class="inline-flex items-center gap-2 bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition shadow-md">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Mulai Belanja</span>
                    </a>
                </div>
                @endforelse
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-receipt text-4xl text-gray-400"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Pesanan</h2>
                <p class="text-gray-500 mb-6">Anda belum memiliki riwayat pesanan.</p>
                <a href="{{ url('/#books') }}" class="inline-flex items-center gap-2 bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition shadow-md">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Mulai Belanja</span>
                </a>
            </div>
        @endif
    </div>
</div>

<script>
function confirmPayment(transactionId) {
    if (confirm('Konfirmasi pembayaran untuk pesanan ini?')) {
        axios.put(`/api/transactions/${transactionId}/status`, { status: 'paid' })
            .then(response => {
                if (response.data.success) {
                    showNotification('Pembayaran berhasil dikonfirmasi!', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showNotification('Gagal konfirmasi pembayaran', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (error.response?.status === 403) {
                    showNotification('Anda tidak memiliki akses untuk mengubah status', 'error');
                } else {
                    showNotification('Terjadi kesalahan', 'error');
                }
            });
    }
}

// Filter functionality
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.remove('bg-red-600', 'text-white');
            b.classList.add('bg-gray-100', 'text-gray-700');
        });
        btn.classList.remove('bg-gray-100', 'text-gray-700');
        btn.classList.add('bg-red-600', 'text-white');
        
        document.querySelectorAll('.order-card').forEach(card => {
            if (filter === 'all' || card.dataset.status === filter) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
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
    setTimeout(() => div.remove(), 2500);
}
</script>
@endsection