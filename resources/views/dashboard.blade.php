@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-600 mt-1">Welcome back, <strong class="text-red-600">{{ session('user.name') ?? 'Admin User' }}</strong>!</p>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Books</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalBooks ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-book text-blue-600 text-xl"></i>
                </div>
            </div>
            <a href="{{ url('/admin/books') }}" class="text-sm text-blue-600 mt-3 inline-block hover:underline">Lihat Detail →</a>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Transactions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalTransactions ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                </div>
            </div>
            <a href="{{ url('/admin/transactions') }}" class="text-sm text-green-600 mt-3 inline-block hover:underline">Lihat Detail →</a>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Customers</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalCustomers ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-orange-600 text-xl"></i>
                </div>
            </div>
            <a href="{{ url('/admin/customers') }}" class="text-sm text-orange-600 mt-3 inline-block hover:underline">Lihat Detail →</a>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-bolt text-yellow-500 mr-2"></i> Quick Actions
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ url('/admin/books/create') }}" class="bg-indigo-50 text-indigo-600 p-4 rounded-xl text-center hover:bg-indigo-100 transition transform hover:scale-105">
                <i class="fas fa-plus-circle text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">Add Book</span>
            </a>
            <a href="{{ url('/admin/transactions/create') }}" class="bg-green-50 text-green-600 p-4 rounded-xl text-center hover:bg-green-100 transition transform hover:scale-105">
                <i class="fas fa-cart-plus text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">New Transaction</span>
            </a>
            <a href="{{ url('/admin/export') }}" class="bg-blue-50 text-blue-600 p-4 rounded-xl text-center hover:bg-blue-100 transition transform hover:scale-105">
                <i class="fas fa-download text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">Export Data</span>
            </a>
            <a href="{{ url('/admin/chart') }}" class="bg-purple-50 text-purple-600 p-4 rounded-xl text-center hover:bg-purple-100 transition transform hover:scale-105">
                <i class="fas fa-chart-line text-2xl mb-2 block"></i>
                <span class="text-sm font-medium">View Chart</span>
            </a>
        </div>
    </div>
</div>
@endsection