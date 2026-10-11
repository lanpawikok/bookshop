@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-chart-line text-red-500 text-2xl"></i>
                <h1 class="text-3xl font-bold text-gray-800">Sales Analytics</h1>
            </div>
            <p class="text-gray-500 text-sm">Visualisasi data penjualan dan performa toko</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Penjualan</p>
                        <p class="text-2xl font-bold text-gray-800" id="totalSales">Rp 0</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-chart-line text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Transaksi</p>
                        <p class="text-2xl font-bold text-gray-800" id="totalTransactions">0</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-receipt text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Rata-rata per Transaksi</p>
                        <p class="text-2xl font-bold text-gray-800" id="avgTransaction">Rp 0</p>
                    </div>
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-calculator text-yellow-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Periode</p>
                        <p class="text-2xl font-bold text-gray-800" id="period">6 Bulan</p>
                    </div>
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-purple-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Periode -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <div class="flex flex-wrap gap-2 items-center justify-between">
                <div class="flex gap-2">
                    <button onclick="changePeriod(1)" class="period-btn px-4 py-2 text-sm rounded-lg bg-gray-100 text-gray-600 hover:bg-red-600 hover:text-white transition">1 Bulan</button>
                    <button onclick="changePeriod(3)" class="period-btn px-4 py-2 text-sm rounded-lg bg-gray-100 text-gray-600 hover:bg-red-600 hover:text-white transition">3 Bulan</button>
                    <button onclick="changePeriod(6)" class="period-btn px-4 py-2 text-sm rounded-lg bg-red-600 text-white transition">6 Bulan</button>
                    <button onclick="changePeriod(12)" class="period-btn px-4 py-2 text-sm rounded-lg bg-gray-100 text-gray-600 hover:bg-red-600 hover:text-white transition">12 Bulan</button>
                </div>
                <div class="flex gap-2">
                    <input type="month" id="filterMonth" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-red-500">
                    <button onclick="filterByMonth()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition">Filter Bulan</button>
                    <button onclick="resetFilter()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition">Reset</button>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
            <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-chart-line text-red-500"></i>
                            Grafik Penjualan
                        </h2>
                        <p class="text-xs text-gray-500 mt-1">Data penjualan per bulan</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <canvas id="salesChart" width="400" height="300" style="max-height: 400px;"></canvas>
            </div>
        </div>

        <!-- Detail Transaksi Bulan Ini -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
            <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white" id="monthlyHeader">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-calendar-day text-red-500"></i>
                    Detail Transaksi Bulan Ini
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody id="monthlyTransactions" class="bg-white divide-y divide-gray-100">
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Transactions Table -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="border-b border-gray-100 px-6 py-4 bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-history text-red-500"></i>
                    Semua Transaksi Terbaru
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody id="recentTransactions" class="bg-white divide-y divide-gray-100">
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let salesChart = null;
let currentPeriod = 6;
let allTransactions = [];
let currentFilterMonth = '';

async function loadChart() {
    try {
        const response = await axios.get('/api/chart-data');
        const data = response.data;
        
        let labels = data.labels || [];
        let salesData = data.data || [];
        let countsData = data.counts || [];
        
        labels = labels.slice(-currentPeriod);
        salesData = salesData.slice(-currentPeriod);
        countsData = countsData.slice(-currentPeriod);
        
        const totalSales = salesData.reduce((a, b) => a + b, 0);
        const totalTrans = countsData.reduce((a, b) => a + b, 0);
        const avgTrans = totalTrans > 0 ? totalSales / totalTrans : 0;
        
        document.getElementById('totalSales').innerHTML = `Rp ${totalSales.toLocaleString('id-ID')}`;
        document.getElementById('totalTransactions').innerHTML = totalTrans;
        document.getElementById('avgTransaction').innerHTML = `Rp ${Math.round(avgTrans).toLocaleString('id-ID')}`;
        document.getElementById('period').innerHTML = `${currentPeriod} Bulan`;
        
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        if (salesChart) salesChart.destroy();
        
        salesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Penjualan (Rp)',
                        data: salesData,
                        backgroundColor: 'rgba(239, 68, 68, 0.7)',
                        borderRadius: 8,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Jumlah Transaksi',
                        data: countsData,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        type: 'line',
                        tension: 0.3,
                        fill: false,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                let value = context.raw;
                                if (context.dataset.label.includes('Penjualan')) {
                                    return label + ': Rp ' + value.toLocaleString('id-ID');
                                }
                                return label + ': ' + value + ' transaksi';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Nominal Penjualan (Rp)', color: '#ef4444' },
                        ticks: { callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); } }
                    },
                    y1: {
                        position: 'right',
                        beginAtZero: true,
                        title: { display: true, text: 'Jumlah Transaksi', color: '#3b82f6' },
                        grid: { drawOnChartArea: false },
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error loading chart:', error);
        showNotification('Gagal memuat chart', 'error');
    }
}

async function loadTransactions() {
    try {
        const response = await axios.get('/api/transactions');
        if (response.data.success) {
            allTransactions = response.data.data || [];
            displayRecentTransactions();
            displayMonthlyTransactions();
        } else {
            console.error('API response not success:', response.data);
            document.getElementById('recentTransactions').innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Gagal memuat data</td></tr>';
            document.getElementById('monthlyTransactions').innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Gagal memuat data</td></tr>';
        }
    } catch (error) {
        console.error('Error loading transactions:', error);
        document.getElementById('recentTransactions').innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Gagal memuat data: ' + (error.message || 'Unknown error') + '</td></tr>';
        document.getElementById('monthlyTransactions').innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Gagal memuat data</td></tr>';
    }
}

function displayRecentTransactions() {
    const recent = allTransactions.slice(0, 10);
    const tbody = document.getElementById('recentTransactions');
    
    if (recent.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada transaksi</td></tr>';
        return;
    }
    
    const statusColors = { pending: 'bg-yellow-100 text-yellow-800', paid: 'bg-green-100 text-green-800', berhasil: 'bg-emerald-100 text-emerald-800', cancelled: 'bg-red-100 text-red-800' };
    const statusText = { pending: 'Menunggu', paid: 'Dibayar', berhasil: 'Berhasil', cancelled: 'Batal' };
    
    tbody.innerHTML = recent.map(t => `
        <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 text-sm font-mono text-gray-600">${t.invoice_number}</td>
            <td class="px-6 py-4 text-sm text-gray-700">${t.customer_name || '-'}</td>
            <td class="px-6 py-4 text-sm font-semibold text-red-600">Rp ${new Intl.NumberFormat('id-ID').format(t.total_amount)}</td>
            <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full ${statusColors[t.status]}">${statusText[t.status] || t.status}</span></td>
            <td class="px-6 py-4 text-sm text-gray-500">${new Date(t.created_at).toLocaleDateString('id-ID')}</td>
        </tr>
    `).join('');
}

function displayMonthlyTransactions() {
    const now = new Date();
    const currentMonth = now.getMonth();
    const currentYear = now.getFullYear();
    
    let filtered = allTransactions;
    
    if (currentFilterMonth) {
        const [year, month] = currentFilterMonth.split('-');
        filtered = allTransactions.filter(t => {
            const date = new Date(t.created_at);
            return date.getFullYear() == year && (date.getMonth() + 1) == month;
        });
    } else {
        filtered = allTransactions.filter(t => {
            const date = new Date(t.created_at);
            return date.getMonth() === currentMonth && date.getFullYear() === currentYear;
        });
    }
    
    const tbody = document.getElementById('monthlyTransactions');
    
    if (filtered.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Tidak ada transaksi pada periode ini</td></tr>';
        const monthlyTotal = 0;
        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const titleText = currentFilterMonth ? `Detail Transaksi Bulan ${monthNames[parseInt(currentFilterMonth.split('-')[1]) - 1]} ${currentFilterMonth.split('-')[0]}` : `Detail Transaksi Bulan Ini (${monthNames[currentMonth]} ${currentYear})`;
        document.querySelector('#monthlyHeader h2').innerHTML = `<i class="fas fa-calendar-day text-red-500"></i> ${titleText} - Total: Rp 0 (0 transaksi)`;
        return;
    }
    
    filtered.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    
    const statusColors = { pending: 'bg-yellow-100 text-yellow-800', paid: 'bg-green-100 text-green-800', berhasil: 'bg-emerald-100 text-emerald-800', cancelled: 'bg-red-100 text-red-800' };
    const statusText = { pending: 'Menunggu', paid: 'Dibayar', berhasil: 'Berhasil', cancelled: 'Batal' };
    
    tbody.innerHTML = filtered.map(t => `
        <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 text-sm text-gray-500">${new Date(t.created_at).toLocaleDateString('id-ID')}</td>
            <td class="px-6 py-4 text-sm font-mono text-gray-600">${t.invoice_number}</td>
            <td class="px-6 py-4 text-sm text-gray-700">${t.customer_name || '-'}</td>
            <td class="px-6 py-4 text-sm font-semibold text-red-600">Rp ${new Intl.NumberFormat('id-ID').format(t.total_amount)}</td>
            <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full ${statusColors[t.status]}">${statusText[t.status] || t.status}</span></td>
        </tr>
    `).join('');
    
    const monthlyTotal = filtered.reduce((sum, t) => sum + t.total_amount, 0);
    const monthlyCount = filtered.length;
    const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const titleText = currentFilterMonth ? `Detail Transaksi Bulan ${monthNames[parseInt(currentFilterMonth.split('-')[1]) - 1]} ${currentFilterMonth.split('-')[0]}` : `Detail Transaksi Bulan Ini (${monthNames[currentMonth]} ${currentYear})`;
    document.querySelector('#monthlyHeader h2').innerHTML = `<i class="fas fa-calendar-day text-red-500"></i> ${titleText} - Total: Rp ${monthlyTotal.toLocaleString('id-ID')} (${monthlyCount} transaksi)`;
}

function changePeriod(months) {
    currentPeriod = months;
    loadChart();
}

function filterByMonth() {
    const monthPicker = document.getElementById('filterMonth');
    if (monthPicker.value) {
        currentFilterMonth = monthPicker.value;
        displayMonthlyTransactions();
    } else {
        showNotification('Pilih bulan terlebih dahulu', 'warning');
    }
}

function resetFilter() {
    currentFilterMonth = '';
    document.getElementById('filterMonth').value = '';
    displayMonthlyTransactions();
}

function showNotification(message, type = 'success') {
    const colors = { success: 'bg-green-500', error: 'bg-red-500', warning: 'bg-yellow-500', info: 'bg-blue-500' };
    const div = document.createElement('div');
    div.className = `fixed top-20 right-4 z-50 px-4 py-2.5 rounded-lg text-white text-sm ${colors[type]} shadow-lg`;
    div.innerHTML = message;
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}

// Load saat halaman dibuka
document.addEventListener('DOMContentLoaded', () => {
    loadChart();
    loadTransactions();
});
</script>
@endsection