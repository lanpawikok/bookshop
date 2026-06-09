@extends('layouts.app')

@section('content')
<div>
    <h1 class="text-3xl font-bold mb-6">Welcome, {{ $user['name'] }}! 🛒</h1>
    <p class="text-gray-600 mb-8">Ini adalah halaman pembeli. Anda bisa belanja buku dan melihat riwayat belanja.</p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Buku Tersedia</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $stats['totalBooks'] ?? 0 }}</p>
                </div>
                <i class="fas fa-book text-4xl text-indigo-300"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Belanja Saya</p>
                    <p class="text-3xl font-bold text-green-600">Rp {{ number_format($stats['mySpending'] ?? 0, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-shopping-cart text-4xl text-green-300"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Jumlah Transaksi Saya</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $stats['myTransactions'] ?? 0 }}</p>
                </div>
                <i class="fas fa-receipt text-4xl text-orange-300"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <a href="{{ route('books.index') }}" class="bg-indigo-50 text-indigo-600 p-4 rounded-lg text-center hover:bg-indigo-100 transition">
                <i class="fas fa-book text-2xl mb-2 block"></i>
                <span>Lihat Buku</span>
            </a>
            <a href="{{ route('transactions.create') }}" class="bg-green-50 text-green-600 p-4 rounded-lg text-center hover:bg-green-100 transition">
                <i class="fas fa-cart-plus text-2xl mb-2 block"></i>
                <span>Beli Buku</span>
            </a>
            <a href="{{ route('transactions.index') }}" class="bg-blue-50 text-blue-600 p-4 rounded-lg text-center hover:bg-blue-100 transition">
                <i class="fas fa-history text-2xl mb-2 block"></i>
                <span>Riwayat Belanja</span>
            </a>
        </div>
    </div>
</div>
@endsection