@extends('layouts.app')

@section('content')
<div>
    <h1 class="text-3xl font-bold mb-6">New Transaction</h1>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Cart Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Shopping Cart</h2>
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Customer</label>
                <select id="customer_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Select Customer</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer['id'] }}">{{ $customer['name'] }} - {{ $customer['email'] }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="border-t pt-4 mb-4">
                <h3 class="font-bold mb-2">Add Items</h3>
                <div class="flex gap-2">
                    <select id="book_id" class="flex-1 px-4 py-2 border rounded-lg">
                        <option value="">Select Book</option>
                        @foreach($books as $book)
                        <option value="{{ $book['id'] }}" data-price="{{ $book['price'] }}" data-stock="{{ $book['stock'] }}">
                            {{ $book['title'] }} - Rp {{ number_format($book['price'], 0, ',', '.') }} (Stock: {{ $book['stock'] }})
                        </option>
                        @endforeach
                    </select>
                    <input type="number" id="quantity" class="w-24 px-4 py-2 border rounded-lg" placeholder="Qty" min="1" value="1">
                    <button onclick="addToCart()" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            
            <div id="cartItems" class="mb-4"></div>
            
            <div class="border-t pt-4">
                <div class="flex justify-between text-xl font-bold mb-4">
                    <span>Total:</span>
                    <span id="totalAmount">Rp 0</span>
                </div>
                <button onclick="checkout()" class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-check-circle mr-2"></i> Process Transaction
                </button>
            </div>
        </div>
        
        <!-- Instructions -->
        <div class="bg-blue-50 rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">How to Create Transaction</h2>
            <ol class="list-decimal list-inside space-y-2">
                <li>Select a customer from the dropdown</li>
                <li>Select a book and quantity, then click "Add"</li>
                <li>Repeat step 2 to add more books</li>
                <li>Review the cart and total amount</li>
                <li>Click "Process Transaction" to complete</li>
            </ol>
            <div class="mt-4 p-3 bg-yellow-100 rounded">
                <p class="text-sm"><strong>Note:</strong> Stock will be automatically reduced after transaction.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let cart = [];

function addToCart() {
    const bookSelect = document.getElementById('book_id');
    const bookId = bookSelect.value;
    const bookName = bookSelect.options[bookSelect.selectedIndex]?.text.split(' - ')[0];
    const price = parseInt(bookSelect.options[bookSelect.selectedIndex]?.dataset.price);
    const quantity = parseInt(document.getElementById('quantity').value);
    
    if (!bookId) {
        showNotification('Please select a book', 'warning');
        return;
    }
    
    const existing = cart.find(item => item.book_id === parseInt(bookId));
    if (existing) {
        existing.quantity += quantity;
    } else {
        cart.push({ book_id: parseInt(bookId), title: bookName, price, quantity });
    }
    
    renderCart();
    document.getElementById('quantity').value = 1;
}

function renderCart() {
    const cartDiv = document.getElementById('cartItems');
    let total = 0;
    
    cartDiv.innerHTML = `
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Book</th>
                    <th class="px-4 py-2 text-left">Price</th>
                    <th class="px-4 py-2 text-left">Qty</th>
                    <th class="px-4 py-2 text-left">Subtotal</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                ${cart.map((item, index) => {
                    const subtotal = item.price * item.quantity;
                    total += subtotal;
                    return `
                        <tr>
                            <td class="px-4 py-2">${item.title}</td>
                            <td class="px-4 py-2">Rp ${item.price.toLocaleString()}</td>
                            <td class="px-4 py-2">${item.quantity}</td>
                            <td class="px-4 py-2">Rp ${subtotal.toLocaleString()}</td>
                            <td class="px-4 py-2">
                                <button onclick="removeFromCart(${index})" class="text-red-500">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                }).join('')}
            </tbody>
        </table>
    `;
    
    document.getElementById('totalAmount').innerText = `Rp ${total.toLocaleString()}`;
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

async function checkout() {
    const customerId = document.getElementById('customer_id').value;
    
    if (!customerId) {
        showNotification('Please select a customer', 'warning');
        return;
    }
    
    if (cart.length === 0) {
        showNotification('Cart is empty', 'warning');
        return;
    }
    
    const items = cart.map(item => ({
        book_id: item.book_id,
        quantity: item.quantity
    }));
    
    try {
        const response = await axios.post('/api/transactions', {
            customer_id: customerId,
            items: items
        });
        
        showNotification('Transaction successful! Invoice: ' + response.data.invoice_number);
        cart = [];
        renderCart();
        document.getElementById('customer_id').value = '';
    } catch (error) {
        showNotification('Transaction failed: ' + (error.response?.data?.message || 'Error'), 'error');
    }
}
</script>
@endpush
@endsection