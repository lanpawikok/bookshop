@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-download text-red-500 text-2xl"></i>
                <h1 class="text-3xl font-bold text-gray-800">Export Data</h1>
            </div>
            <p class="text-gray-500 text-sm">Ekspor data transaksi ke berbagai format</p>
        </div>

        <!-- Stats Preview -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Transaksi</p>
                        <p class="text-2xl font-bold text-gray-800" id="totalTransactions">0</p>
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
                        <p class="text-2xl font-bold text-green-600" id="totalRevenue">Rp 0</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-green-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Options -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Excel Export -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="bg-gradient-to-r from-green-50 to-white p-6 text-center border-b border-green-100">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-excel text-4xl text-green-600"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Export to Excel</h2>
                    <p class="text-gray-500 text-sm mt-1">Download data transaksi dalam format CSV/Excel</p>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Mendukung filter tanggal</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Format tabel rapi</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Bisa dibuka di Microsoft Excel / Google Sheets</span>
                    </div>
                    <button onclick="exportExcel()" 
                            class="w-full mt-4 bg-gradient-to-r from-green-600 to-green-700 text-white py-3 rounded-xl font-semibold hover:from-green-700 hover:to-green-800 transition shadow-md flex items-center justify-center gap-2">
                        <i class="fas fa-download"></i>
                        <span>Download Excel</span>
                    </button>
                </div>
            </div>

            <!-- PDF Export -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="bg-gradient-to-r from-red-50 to-white p-6 text-center border-b border-red-100">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-pdf text-4xl text-red-600"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Export to PDF</h2>
                    <p class="text-gray-500 text-sm mt-1">Download data transaksi dalam format PDF</p>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Mendukung filter tanggal</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Layout profesional untuk laporan</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>Siap cetak / print</span>
                    </div>
                    <button onclick="exportPDF()" 
                            class="w-full mt-4 bg-gradient-to-r from-red-600 to-red-700 text-white py-3 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 transition shadow-md flex items-center justify-center gap-2">
                        <i class="fas fa-download"></i>
                        <span>Download PDF</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Date Filter Section -->
        <div class="bg-white rounded-xl shadow-sm p-5 mt-8 border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="fas fa-filter text-red-500"></i>
                Filter Data Sebelum Export
            </h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Dari Tanggal</label>
                    <input type="date" id="start_date" class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Sampai Tanggal</label>
                    <input type="date" id="end_date" class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500">
                </div>
            </div>
            <div class="mt-3">
                <label class="block text-sm text-gray-600 mb-1">Status</label>
                <select id="status_filter" class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500">
                    <option value="all">Semua Status</option>
                    <option value="pending">Menunggu Pembayaran</option>
                    <option value="paid">Dibayar</option>
                    <option value="berhasil">Berhasil</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>
            </div>
        </div>
    </div>
</div>

<script>
// Fetch stats from API
async function fetchStats() {
    try {
        const response = await axios.get('/api/transactions');
        if (response.data.success) {
            const transactions = response.data.data || [];
            document.getElementById('totalTransactions').textContent = transactions.length;
            
            const totalRevenue = transactions
                .filter(t => ['paid', 'berhasil'].includes(t.status))
                .reduce((sum, t) => sum + (t.total_amount || 0), 0);
            document.getElementById('totalRevenue').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(totalRevenue)}`;
        }
    } catch (error) {
        console.error('Error fetching stats:', error);
    }
}

async function exportExcel() {
    const startDate = document.getElementById('start_date')?.value || '';
    const endDate = document.getElementById('end_date')?.value || '';
    const status = document.getElementById('status_filter')?.value || 'all';
    
    let url = '/api/export-excel';
    const params = new URLSearchParams();
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    if (status !== 'all') params.append('status', status);
    
    if (params.toString()) {
        url += '?' + params.toString();
    }
    
    showNotification('Memproses export Excel...', 'info');
    
    try {
        const response = await axios.get(url, {
            responseType: 'blob'
        });
        
        const blob = new Blob([response.data], { type: 'text/csv' });
        const link = document.createElement('a');
        const objectUrl = URL.createObjectURL(blob);
        link.href = objectUrl;
        link.download = `transactions_${new Date().toISOString().slice(0,19)}.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(objectUrl);
        
        showNotification('Export Excel berhasil!', 'success');
    } catch (error) {
        console.error('Export error:', error);
        showNotification('Gagal export Excel', 'error');
    }
}

async function exportPDF() {
    const startDate = document.getElementById('start_date')?.value || '';
    const endDate = document.getElementById('end_date')?.value || '';
    const status = document.getElementById('status_filter')?.value || 'all';
    
    let url = '/api/export-pdf';
    const params = new URLSearchParams();
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    if (status !== 'all') params.append('status', status);
    
    if (params.toString()) {
        url += '?' + params.toString();
    }
    
    showNotification('Memproses export PDF...', 'info');
    
    try {
        const response = await axios.get(url, {
            responseType: 'blob'
        });
        
        const blob = new Blob([response.data], { type: 'application/pdf' });
        const link = document.createElement('a');
        const objectUrl = URL.createObjectURL(blob);
        link.href = objectUrl;
        link.download = `transactions_${new Date().toISOString().slice(0,19)}.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(objectUrl);
        
        showNotification('Export PDF berhasil!', 'success');
    } catch (error) {
        console.error('Export error:', error);
        showNotification('Gagal export PDF', 'error');
    }
}

fetchStats();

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
    setTimeout(() => div.remove(), 3000);
}
</script>
@endsection