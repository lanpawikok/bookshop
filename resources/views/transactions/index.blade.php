@extends('layouts.app')

@section('content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Transactions History</h1>
        <a href="{{ route('transactions.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
            <i class="fas fa-plus mr-2"></i> New Transaction
        </a>
    </div>
    
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $transaction['invoice_number'] }}</td>
                    <td class="px-6 py-4">{{ $transaction['customer_name'] ?? 'N/A' }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($transaction['total_amount'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full 
                            @if($transaction['status'] == 'paid') bg-green-100 text-green-800
                            @elseif($transaction['status'] == 'berhasil') bg-emerald-100 text-emerald-800
                            @elseif($transaction['status'] == 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $transaction['status'] == 'berhasil' ? 'Berhasil' : ucfirst($transaction['status']) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ date('d M Y', strtotime($transaction['created_at'])) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No transactions found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection