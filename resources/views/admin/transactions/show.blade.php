@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-6">
        <a href="{{ url('/admin/transactions') }}" class="text-red-600 hover:text-red-700 mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Transaksi
        </a>
        <h1 class="text-3xl font-bold text-gray-800">Detail Transaksi</h1>
        <p class="text-gray-500 text-sm mt-1">Informasi lengkap transaksi</p>
    </div>
    
    @if($transaction)
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b bg-gray-50">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Invoice</p>
                    <p class="font-bold text-gray-800">{{ $transaction[0]['invoice_number'] }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal</p>
                    <p class="font-medium">{{ date('d F Y H:i', strtotime($transaction[0]['created_at'])) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Customer</p>
                    <p class="font-medium">{{ $transaction[0]['customer_name'] ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Kasir</p>
                    <p class="font-medium">{{ $transaction[0]['user_name'] ?? '-' }}</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Detail Produk</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Buku</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Harga</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Jumlah</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($transaction as $item)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $item['book_title'] ?? 'Buku' }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3">{{ $item['quantity'] }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                        </tr>
                        @php $total += $item['subtotal']; @endphp
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-bold">Total</td>
                            <td class="px-4 py-3 font-bold text-red-600">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <div class="p-6 border-t bg-gray-50">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Status Pembayaran</p>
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
                    <span class="px-3 py-1 text-sm rounded-full {{ $statusColors[$transaction[0]['status']] ?? 'bg-gray-100' }}">
                        {{ $statusText[$transaction[0]['status']] ?? $transaction[0]['status'] }}
                    </span>
                </div>
                
                @if($transaction[0]['status'] == 'pending')
                <div class="flex space-x-3">
                    <button onclick="updateStatus({{ $transaction[0]['id'] }}, 'paid')" 
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-check-circle mr-2"></i> Konfirmasi Pembayaran
                    </button>
                    <button onclick="updateStatus({{ $transaction[0]['id'] }}, 'cancelled')" 
                            class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-times-circle mr-2"></i> Batalkan
                    </button>
                </div>
                @elseif($transaction[0]['status'] == 'paid')
                <div class="flex space-x-3">
                    <button onclick="updateStatus({{ $transaction[0]['id'] }}, 'berhasil')" 
                            class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                        <i class="fas fa-flag-checkered mr-2"></i> Berhasil
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-md p-8 text-center">
        <i class="fas fa-receipt text-5xl text-gray-400 mb-4"></i>
        <p class="text-gray-500">Transaksi tidak ditemukan</p>
        <a href="{{ url('/admin/transactions') }}" class="mt-4 inline-block text-red-600 hover:underline">Kembali</a>
    </div>
    @endif
</div>

<script>
function updateStatus(transactionId, status) {
    const statusText = status === 'paid' ? 'dibayar' : status === 'berhasil' ? 'berhasil' : 'dibatalkan';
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
                showNotification('Terjadi kesalahan', 'error');
            });
    }
}
</script>
@endsection