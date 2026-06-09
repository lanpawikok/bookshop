@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ url('/cart') }}" class="inline-flex items-center gap-2 text-red-600 hover:text-red-700 mb-4 transition group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition"></i>
                <span>Kembali ke Keranjang</span>
            </a>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Checkout</h1>
                    <p class="text-gray-500 text-sm mt-1">Konfirmasi pesanan dan data pengiriman Anda</p>
                </div>
                <div class="hidden md:flex items-center gap-2 text-sm">
                    <div class="flex items-center gap-1 text-green-600">
                        <i class="fas fa-check-circle"></i>
                        <span>Keranjang</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                    <div class="flex items-center gap-1 text-red-600 font-semibold">
                        <span class="w-5 h-5 bg-red-600 text-white rounded-full flex items-center justify-center text-xs">2</span>
                        <span>Checkout</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                    <div class="flex items-center gap-1 text-gray-400">
                        <span class="w-5 h-5 bg-gray-200 rounded-full flex items-center justify-center text-xs">3</span>
                        <span>Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Form Checkout -->
            <div class="lg:col-span-2">
                <!-- Delivery Information -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-6">
                    <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white">
                        <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-truck text-red-500"></i>
                            Informasi Pengiriman
                        </h2>
                    </div>
                    
                    <div class="p-6">
                        <form id="checkoutForm">
                            @csrf
                            <div class="grid md:grid-cols-2 gap-5 mb-5">
                                <div>
                                    <label class="block text-gray-700 text-sm font-medium mb-2">Nama Lengkap *</label>
                                    <div class="relative">
                                        <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                        <input type="text" id="name" value="{{ $user['name'] ?? '' }}" 
                                               class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                               placeholder="Nama lengkap" required>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-medium mb-2">Email *</label>
                                    <div class="relative">
                                        <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                        <input type="email" id="email" value="{{ $user['email'] ?? '' }}" 
                                               class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                               placeholder="Email aktif" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-5">
                                <label class="block text-gray-700 text-sm font-medium mb-2">Nomor Telepon *</label>
                                <div class="relative">
                                    <i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="tel" id="phone" 
                                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                           placeholder="0812 3456 7890" required>
                                </div>
                            </div>
                            
                            <div class="mb-5">
                                <label class="block text-gray-700 text-sm font-medium mb-2">Alamat Lengkap *</label>
                                <div class="relative">
                                    <i class="fas fa-map-marker-alt absolute left-3 top-3 text-gray-400 text-sm"></i>
                                    <textarea id="address" rows="3" 
                                              class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                              placeholder="Jl. Contoh No. 123, RT/RW, Kelurahan, Kecamatan" required></textarea>
                                </div>
                            </div>
                            
                            <div class="grid md:grid-cols-2 gap-5 mb-5">
                                <div>
                                    <label class="block text-gray-700 text-sm font-medium mb-2">Kota *</label>
                                    <div class="relative">
                                        <i class="fas fa-city absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                        <input type="text" id="city" 
                                               class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                               placeholder="Kota/Kabupaten" required>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-medium mb-2">Kode Pos</label>
                                    <div class="relative">
                                        <i class="fas fa-mail-bulk absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                        <input type="text" id="postal_code" 
                                               class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                               placeholder="Kode pos">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-5">
                                <label class="block text-gray-700 text-sm font-medium mb-2">Catatan (Opsional)</label>
                                <textarea id="notes" rows="2" 
                                          class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-100 transition" 
                                          placeholder="Catatan untuk penjual (misal: waktu pengiriman)"></textarea>
                            </div>
                            
                            <!-- Payment Methods -->
                            <div class="mb-6">
                                <label class="block text-gray-700 text-sm font-medium mb-3">Metode Pembayaran</label>
                                <div class="grid grid-cols-3 gap-3">
                                    <label class="flex items-center justify-center gap-2 p-3 border border-gray-200 rounded-xl cursor-pointer hover:border-red-500 transition has-[:checked]:border-red-500 has-[:checked]:bg-red-50">
                                        <input type="radio" name="payment_method" value="cod" class="w-4 h-4 text-red-600" checked>
                                        <i class="fas fa-money-bill-wave text-gray-500"></i>
                                        <span class="text-sm">COD</span>
                                    </label>
                                    <label class="flex items-center justify-center gap-2 p-3 border border-gray-200 rounded-xl cursor-pointer hover:border-red-500 transition has-[:checked]:border-red-500 has-[:checked]:bg-red-50">
                                        <input type="radio" name="payment_method" value="transfer" class="w-4 h-4 text-red-600">
                                        <i class="fas fa-university text-gray-500"></i>
                                        <span class="text-sm">Transfer</span>
                                    </label>
                                    <label class="flex items-center justify-center gap-2 p-3 border border-gray-200 rounded-xl cursor-pointer hover:border-red-500 transition has-[:checked]:border-red-500 has-[:checked]:bg-red-50">
                                        <input type="radio" name="payment_method" value="qris" class="w-4 h-4 text-red-600">
                                        <i class="fas fa-qrcode text-gray-500"></i>
                                        <span class="text-sm">QRIS</span>
                                    </label>
                                </div>
                            </div>
                            
                            <button type="submit" id="submitBtn" 
                                    class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white py-3.5 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 transition shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                <i class="fas fa-check-circle"></i>
                                <span>Konfirmasi Pesanan</span>
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Shipping Info Banner -->
                <div class="bg-blue-50 rounded-xl p-4 flex items-start gap-3">
                    <i class="fas fa-info-circle text-blue-500 text-lg mt-0.5"></i>
                    <div class="text-sm text-gray-600">
                        <p class="font-semibold text-gray-800">Informasi Pengiriman</p>
                        <p>Pengiriman akan diproses dalam 1x24 jam setelah pembayaran dikonfirmasi. Gratis ongkir untuk pembelian minimal Rp150.000.</p>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24 border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100 flex items-center gap-2">
                        <i class="fas fa-receipt text-red-500"></i>
                        Ringkasan Pesanan
                    </h2>
                    
                    <div class="space-y-3 mb-4 max-h-80 overflow-y-auto custom-scrollbar">
                        @foreach($cart as $item)
                        <div class="flex justify-between items-start gap-3 py-2 border-b border-gray-50">
                            <div class="flex gap-2 flex-1">
                                <div class="w-12 h-16 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    @if(isset($item['cover_image']) && $item['cover_image'])
                                        <img src="http://localhost:8000/uploads/{{ $item['cover_image'] }}" alt="" class="h-full object-contain p-1">
                                    @else
                                        <i class="fas fa-book text-gray-400 text-sm"></i>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800 text-sm line-clamp-2">{{ $item['title'] }}</p>
                                    <p class="text-gray-400 text-xs mt-1">x{{ $item['quantity'] }}</p>
                                </div>
                            </div>
                            <p class="font-semibold text-gray-800 text-sm whitespace-nowrap">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="border-t border-gray-100 pt-4 space-y-3">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span class="font-medium" id="subtotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Biaya Pengiriman</span>
                            <span class="text-green-600"><i class="fas fa-check-circle text-xs mr-1"></i> Gratis</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Diskon Voucher</span>
                            <span class="text-red-600" id="discountAmount">- Rp 0</span>
                        </div>
                        <div class="border-t border-dashed border-gray-200 pt-3 mt-2">
                            <div class="flex justify-between items-baseline">
                                <span class="text-gray-800 font-semibold">Total</span>
                                <span class="text-2xl font-bold text-red-600" id="grandTotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">*Belum termasuk pajak</p>
                        </div>
                    </div>
                    
                    <!-- Voucher Input -->
                    <div class="mt-5 pt-3 border-t border-gray-100">
                        <div class="flex gap-2">
                            <input type="text" id="voucherCode" placeholder="Kode voucher" 
                                   class="flex-1 px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-500 transition">
                            <button id="applyVoucher" class="bg-gray-800 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-red-600 transition">
                                Terapkan
                            </button>
                        </div>
                        <div class="mt-2">
                            <span class="text-[10px] text-gray-400">Kode: GRATIS10 (diskon 10%) | NEW20 (diskon 20%)</span>
                        </div>
                    </div>
                    
                    <!-- Payment Methods Icons -->
                    <div class="mt-5 pt-3 border-t border-gray-100">
                        <p class="text-xs text-gray-500 mb-2">Metode Pembayaran yang Diterima:</p>
                        <div class="flex flex-wrap gap-2">
                            <i class="fab fa-cc-visa text-xl text-gray-500"></i>
                            <i class="fab fa-cc-mastercard text-xl text-gray-500"></i>
                            <i class="fab fa-cc-amex text-xl text-gray-500"></i>
                            <i class="fab fa-paypal text-xl text-gray-500"></i>
                            <i class="fas fa-university text-xl text-gray-500"></i>
                        </div>
                    </div>
                    
                    <!-- Trust Badge -->
                    <div class="mt-4 p-3 bg-gray-50 rounded-xl text-center">
                        <div class="flex items-center justify-center gap-4 text-xs text-gray-500">
                            <span><i class="fas fa-lock text-green-500"></i> Pembayaran Aman</span>
                            <span><i class="fas fa-truck text-green-500"></i> Garansi Pengiriman</span>
                            <span><i class="fas fa-undo-alt text-green-500"></i> 14 Hari Return</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #999;
    }
    input[type="radio"]:checked {
        accent-color: #dc2626;
    }
</style>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrfToken) axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;

function showNotification(msg, type = 'success') {
    const colors = { success: 'bg-green-500', error: 'bg-red-500', warning: 'bg-yellow-500' };
    const div = document.createElement('div');
    div.className = `fixed top-20 right-4 z-50 px-4 py-2.5 rounded-lg text-white text-sm ${colors[type]} shadow-lg`;
    div.innerHTML = msg;
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 2500);
}

// Apply Voucher
document.getElementById('applyVoucher')?.addEventListener('click', () => {
    const voucherCode = document.getElementById('voucherCode').value;
    let discount = 0;
    if (voucherCode === 'GRATIS10') discount = 0.1;
    else if (voucherCode === 'NEW20') discount = 0.2;
    
    if (discount > 0) {
        const subtotalText = document.getElementById('subtotal').textContent;
        const subtotal = parseInt(subtotalText.replace(/[^0-9]/g, '')) || 0;
        const discountAmount = subtotal * discount;
        document.getElementById('discountAmount').textContent = `- Rp ${new Intl.NumberFormat('id-ID').format(discountAmount)}`;
        const newTotal = subtotal - discountAmount;
        document.getElementById('grandTotal').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(newTotal)}`;
        showNotification(`Voucher ${voucherCode} berhasil diterapkan!`, 'success');
    } else {
        showNotification('Kode voucher tidak valid', 'error');
    }
});

// Submit Checkout
document.getElementById('checkoutForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
    submitBtn.disabled = true;
    
    // Get selected payment method
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'cod';
    
    try {
        // Buat customer dulu
        const customerResponse = await axios.post('/api/customers', {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            address: document.getElementById('address').value + ', ' + document.getElementById('city').value + (document.getElementById('postal_code').value ? ', ' + document.getElementById('postal_code').value : '')
        });
        
        if (customerResponse.data.success) {
            const customerId = customerResponse.data.data.id;
            
            // Ambil items dari cart
            const cart = @json($cart);
            const items = Object.values(cart).map(item => ({
                book_id: item.id,
                quantity: item.quantity
            }));
            
            // Buat transaksi
            const transactionResponse = await axios.post('/api/transactions', {
                customer_id: customerId,
                items: items,
                payment_method: paymentMethod,
                notes: document.getElementById('notes').value
            });
            
            if (transactionResponse.data.success) {
                showNotification('Pesanan berhasil dibuat!', 'success');
                await axios.post('/cart/clear');
                setTimeout(() => {
                    window.location.href = '/orders';
                }, 1500);
            } else {
                showNotification('Gagal membuat pesanan: ' + (transactionResponse.data.message || 'Unknown error'), 'error');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        } else {
            showNotification('Gagal menyimpan data customer', 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    } catch (error) {
        console.error('Error:', error);
        let errorMsg = 'Terjadi kesalahan saat memproses pesanan';
        if (error.response?.data?.message) {
            errorMsg = error.response.data.message;
        }
        showNotification(errorMsg, 'error');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});
</script>
@endsection