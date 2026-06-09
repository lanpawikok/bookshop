@extends('layouts.app')

@section('content')
<div>
    <h1 class="text-3xl font-bold mb-6">Daftar Buku</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($books as $book)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if($book['cover_image'])
            <img src="{{ asset('uploads/' . $book['cover_image']) }}" alt="{{ $book['title'] }}" class="w-full h-48 object-cover">
            @else
            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                <i class="fas fa-book text-4xl text-gray-400"></i>
            </div>
            @endif
            <div class="p-4">
                <h3 class="font-bold text-lg mb-1">{{ $book['title'] }}</h3>
                <p class="text-gray-600 text-sm mb-2">{{ $book['category_name'] ?? 'Uncategorized' }}</p>
                <p class="text-indigo-600 font-bold text-xl mb-2">Rp {{ number_format($book['price'], 0, ',', '.') }}</p>
                <p class="text-gray-500 text-sm mb-3">Stok: {{ $book['stock'] }}</p>
                <a href="{{ route('transactions.create') }}?book_id={{ $book['id'] }}" 
                   class="block w-full bg-indigo-600 text-white text-center py-2 rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-shopping-cart mr-2"></i> Beli
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center text-gray-500 py-8">
            Belum ada buku tersedia
        </div>
        @endforelse
    </div>
</div>
@endsection