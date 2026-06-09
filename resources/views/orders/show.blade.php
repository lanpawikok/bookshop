@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-5xl">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ url('/orders') }}" class="inline-flex items-center gap-2 text-red-600 hover:text-red-700 mb-4 transition group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
                <span>Kembali ke Riwayat Pesanan</span>
            </a>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Detail Pesanan</h1>
                    <p class="text-gray-500 text-sm mt-1">Informasi lengkap pesanan Anda</p>
                </div>
                <div class="hidden md:block">
                    @if($transaction[0]['status'] == 'pending')
                        <button onclick="confirmPayment({{ $transaction[0]['id'] }})" 
                                class="inline-flex items-center gap-2 bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 transition shadow-md">
                            <i class="fas fa-credit-card"></i>
                            <span>Konfirmasi Pembayaran</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        @if($transaction && count($transaction) > 0)
        <!-- Status Progress -->
        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full {{ $transaction[0]['status'] != 'cancelled' ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="text-xs mt-2 text-gray-500">Pesanan Dibuat</span>
                        </div>
                        <div class="flex-1 h-1 mx-2 {{ in_array($transaction[0]['status'], ['paid', 'berhasil']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full {{ in_array($transaction[0]['status'], ['paid', 'berhasil']) ? 'bg-green-500' : ($transaction[0]['status'] == 'cancelled' ? 'bg-gray-300' : 'bg-yellow-500') }} flex items-center justify-center text-white">
                                <i class="fas {{ in_array($transaction[0]['status'], ['paid', 'berhasil']) ? 'fa-check' : ($transaction[0]['status'] == 'cancelled' ? 'fa-times' : 'fa-clock') }}"></i>
                            </div>
                            <span class="text-xs mt-2 text-gray-500">{{ $transaction[0]['status'] == 'cancelled' ? 'Dibatalkan' : (in_array($transaction[0]['status'], ['paid', 'berhasil']) ? 'Dibayar' : 'Menunggu Pembayaran') }}</span>
                        </div>
                        <div class="flex-1 h-1 mx-2 {{ in_array($transaction[0]['status'], ['paid', 'berhasil']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full {{ in_array($transaction[0]['status'], ['paid', 'berhasil']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white">
                                <i class="fas fa-truck"></i>
                            </div>
                            <span class="text-xs mt-2 text-gray-500">{{ in_array($transaction[0]['status'], ['paid', 'berhasil']) ? 'Dikirim' : 'Dikirim' }}</span>
                        </div>
                        <div class="flex-1 h-1 mx-2 {{ $transaction[0]['status'] == 'berhasil' ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full {{ $transaction[0]['status'] == 'berhasil' ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white">
                                <i class="fas fa-check-double"></i>
                            </div>
                            <span class="text-xs mt-2 text-gray-500">Selesai</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Info Cards -->
        <div class="grid md:grid-cols-3 gap-5 mb-6">
            <div class="bg-white rounded-xl shadow-md p-5">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-receipt text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Nomor Invoice</p>
                        <p class="font-bold text-gray-800 text-lg">{{ $transaction[0]['invoice_number'] }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-5">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Tanggal Pesanan</p>
                        <p class="font-medium text-gray-800">{{ date('d F Y H:i', strtotime($transaction[0]['created_at'])) }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-5">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 {{ $transaction[0]['status'] == 'pending' ? 'bg-yellow-100' : (in_array($transaction[0]['status'], ['paid','berhasil']) ? 'bg-green-100' : 'bg-red-100') }} rounded-lg flex items-center justify-center">
                        <i class="fas {{ $transaction[0]['status'] == 'pending' ? 'fa-clock text-yellow-600' : (in_array($transaction[0]['status'], ['paid','berhasil']) ? 'fa-check-circle text-green-600' : 'fa-times-circle text-red-600') }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Status Pesanan</p>
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'berhasil' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                            $statusText = [
                                'pending' => 'Menunggu Pembayaran',
                                'paid' => 'Dibayar',
                                'berhasil' => 'Berhasil',
                                'cancelled' => 'Dibatalkan'
                            ];
                        @endphp
                        <span class="inline-block px-2 py-0.5 text-xs rounded-full {{ $statusColors[$transaction[0]['status']] ?? 'bg-gray-100' }} mt-1">
                            {{ $statusText[$transaction[0]['status']] ?? $transaction[0]['status'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-6">
            <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-box text-red-500"></i>
                    Detail Produk
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @php $total = 0; @endphp
                    @foreach($transaction as $item)
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-gray-100 last:border-0">
                        <div class="flex items-center gap-4 flex-1">
                            <div class="w-16 h-20 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                @if(isset($item['cover_image']) && $item['cover_image'])
                                    <img src="http://localhost:8000/uploads/{{ $item['cover_image'] }}" alt="" class="h-full object-contain p-1">
                                @else
                                    <i class="fas fa-book text-2xl text-gray-400"></i>
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $item['book_title'] ?? 'Buku' }}</p>
                                <p class="text-xs text-gray-400 mt-1">SKU: {{ $item['book_id'] ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between md:justify-end gap-6">
                            <div class="text-center min-w-[80px]">
                                <p class="text-xs text-gray-500">Harga</p>
                                <p class="font-medium text-gray-800">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <div class="text-center min-w-[60px]">
                                <p class="text-xs text-gray-500">Jumlah</p>
                                <p class="font-medium text-gray-800">x{{ $item['quantity'] }}</p>
                            </div>
                            <div class="text-center min-w-[100px]">
                                <p class="text-xs text-gray-500">Subtotal</p>
                                <p class="font-bold text-red-600">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                    @php $total += $item['subtotal']; @endphp
                    @endforeach
                </div>
                
                <div class="mt-6 pt-4 border-t border-gray-200">
                    <div class="flex justify-end">
                        <div class="w-full md:w-64">
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Biaya Pengiriman</span>
                                <span class="text-green-600">Gratis</span>
                            </div>
                            <div class="flex justify-between py-2 border-t border-gray-200 mt-2 pt-3">
                                <span class="font-bold text-gray-800 text-lg">Total</span>
                                <span class="font-bold text-red-600 text-xl">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping Information -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-6">
            <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-truck text-red-500"></i>
                    Informasi Pengiriman
                </h3>
            </div>
            <div class="p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Nama Penerima</p>
                        <p class="font-medium text-gray-800">{{ $transaction[0]['customer_name'] ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Metode Pengiriman</p>
                        <p class="font-medium text-gray-800">Pengiriman Standar (2-3 hari)</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500 mb-1">Alamat Pengiriman</p>
                        <p class="font-medium text-gray-800">{{ $transaction[0]['customer_address'] ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Status Pengiriman</p>
                        <p class="font-medium {{ $transaction[0]['status'] == 'cancelled' ? 'text-red-600' : (in_array($transaction[0]['status'], ['paid','berhasil']) ? 'text-green-600' : 'text-yellow-600') }} flex items-center gap-1">
                            <i class="fas {{ $transaction[0]['status'] == 'cancelled' ? 'fa-times-circle' : (in_array($transaction[0]['status'], ['paid','berhasil']) ? 'fa-truck' : 'fa-spinner fa-pulse') }}"></i>
                            {{ $transaction[0]['status'] == 'cancelled' ? 'Dibatalkan' : ($transaction[0]['status'] == 'berhasil' ? 'Terkirim' : ($transaction[0]['status'] == 'paid' ? 'Sedang diproses' : 'Menunggu pembayaran')) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Estimasi Tiba</p>
                        <p class="font-medium text-gray-800">{{ in_array($transaction[0]['status'], ['paid','berhasil']) ? date('d F Y', strtotime('+3 days')) : '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Information -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-credit-card text-red-500"></i>
                    Informasi Pembayaran
                </h3>
            </div>
            <div class="p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Metode Pembayaran</p>
                        <p class="font-medium text-gray-800">Transfer Bank / COD</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Status Pembayaran</p>
                        @if(in_array($transaction[0]['status'], ['paid', 'berhasil']))
                            <p class="font-medium text-green-600 flex items-center gap-1">
                                <i class="fas fa-check-circle"></i> Lunas
                            </p>
                        @elseif($transaction[0]['status'] == 'pending')
                            <p class="font-medium text-yellow-600 flex items-center gap-1">
                                <i class="fas fa-clock"></i> Menunggu Pembayaran
                            </p>
                        @else
                            <p class="font-medium text-red-600 flex items-center gap-1">
                                <i class="fas fa-times-circle"></i> Dibatalkan
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Action Button -->
        @if($transaction[0]['status'] == 'pending')
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-lg md:hidden z-50">
            <button onclick="confirmPayment({{ $transaction[0]['id'] }})" 
                    class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition shadow-md flex items-center justify-center gap-2">
                <i class="fas fa-credit-card"></i>
                <span>Konfirmasi Pembayaran</span>
            </button>
        </div>
        <div class="h-20 md:hidden"></div>
        @endif
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-md p-12 text-center">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-receipt text-4xl text-gray-400"></i>
        </div>
        <h2 class="text-xl font-semibold text-gray-700 mb-2">Pesanan Tidak Ditemukan</h2>
        <p class="text-gray-500 mb-6">Maaf, pesanan yang Anda cari tidak tersedia.</p>
        <a href="{{ url('/orders') }}" class="inline-flex items-center gap-2 bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition shadow-md">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Riwayat Pesanan</span>
        </a>
    </div>
    @endif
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
                showNotification('Terjadi kesalahan', 'error');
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
</script>
@endsection