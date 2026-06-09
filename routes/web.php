<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;

// ==================== HALAMAN UTAMA TOKO ONLINE ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{id}', [HomeController::class, 'productDetail'])->name('product.detail');

// ==================== CART & CHECKOUT (WAJIB LOGIN) ====================
Route::middleware(['web'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
});

// ==================== AUTH ====================
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/register', [PageController::class, 'register'])->name('register');
Route::post('/logout', [PageController::class, 'logout'])->name('logout');

// ==================== PROFILE ====================
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::get('/wishlist', [PageController::class, 'wishlist'])->name('wishlist');

// ==================== ADMIN & CASHIER AREA ====================
Route::prefix('admin')->middleware(['web'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    
    // Books Management
    Route::get('/books', [PageController::class, 'books'])->name('books.index');
    Route::get('/books/create', [PageController::class, 'bookCreate'])->name('books.create');
    Route::get('/books/{id}/edit', [PageController::class, 'bookEdit'])->name('books.edit');
    
    // Categories Management
    Route::get('/categories', [PageController::class, 'categories'])->name('categories.index');
    Route::get('/categories/create', [PageController::class, 'categoryCreate'])->name('categories.create');
    Route::get('/categories/{id}/edit', [PageController::class, 'categoryEdit'])->name('categories.edit');
    
    // Publishers Management
    Route::get('/publishers', [PageController::class, 'publishers'])->name('publishers.index');
    Route::get('/publishers/create', [PageController::class, 'publisherCreate'])->name('publishers.create');
    Route::get('/publishers/{id}/edit', [PageController::class, 'publisherEdit'])->name('publishers.edit');
    
    // Transactions
    Route::get('/transactions', [PageController::class, 'adminTransactions'])->name('admin.transactions');
    Route::get('/transactions/{id}', [PageController::class, 'adminTransactionShow'])->name('admin.transactions.show');
    Route::get('/transactions/create', [PageController::class, 'transactionCreate'])->name('transactions.create');
    
    // Export & Chart
    Route::get('/export', [PageController::class, 'export'])->name('export');
    Route::get('/chart', [PageController::class, 'chart'])->name('chart');
});

// ==================== API ENDPOINTS ====================
Route::prefix('api')->group(function () {
    // Auth
    Route::post('/login', [ApiController::class, 'login']);
    Route::post('/register', [ApiController::class, 'register']);
    Route::get('/check-login', function() {
        $user = session('user');
        return response()->json(['logged_in' => !empty($user)]);
    });
    
    // Upload routes (pindahkan ke sini, BUKAN di admin)
    Route::post('/upload-avatar', [ApiController::class, 'uploadAvatar']);
    Route::post('/upload-cover', [ApiController::class, 'uploadCover']);
    
    // Books
    Route::get('/books', [ApiController::class, 'getBooks']);
    Route::post('/books', [ApiController::class, 'storeBook']);
    Route::put('/books/{id}', [ApiController::class, 'updateBook']);
    Route::delete('/books/{id}', [ApiController::class, 'deleteBook']);
    
    // Categories
    Route::get('/categories', [ApiController::class, 'getCategories']);
    Route::post('/categories', [ApiController::class, 'storeCategory']);
    Route::put('/categories/{id}', [ApiController::class, 'updateCategory']);
    Route::delete('/categories/{id}', [ApiController::class, 'deleteCategory']);
    
    // Publishers
    Route::get('/publishers', [ApiController::class, 'getPublishers']);
    Route::post('/publishers', [ApiController::class, 'storePublisher']);
    Route::put('/publishers/{id}', [ApiController::class, 'updatePublisher']);
    Route::delete('/publishers/{id}', [ApiController::class, 'deletePublisher']);
    
    // Customers
    Route::get('/customers', [ApiController::class, 'getCustomers']);
    Route::post('/customers', [ApiController::class, 'storeCustomer']);
    Route::put('/customers/{id}', [ApiController::class, 'updateCustomer']);
    Route::delete('/customers/{id}', [ApiController::class, 'deleteCustomer']);
    
    // Transactions
    Route::post('/transactions', [ApiController::class, 'storeTransaction']);
    Route::get('/transactions', [ApiController::class, 'getTransactions']);
    Route::get('/transactions/{id}', [ApiController::class, 'getTransaction']);
    Route::put('/transactions/{id}/status', [ApiController::class, 'updateTransactionStatus']);
    
    // Dashboard & Chart
    Route::get('/dashboard/stats', [ApiController::class, 'getDashboardStats']);
    Route::get('/chart/sales', [ApiController::class, 'getChartData']);
    
    // Export
    Route::get('/export-excel', [ApiController::class, 'exportExcel'])->name('api.export.excel');
    Route::get('/export-pdf', [ApiController::class, 'exportPdf'])->name('api.export.pdf');
    Route::get('/export/transactions', [ApiController::class, 'exportTransactions']);
});

// ==================== FALLBACK ROUTE ====================
Route::fallback(function () {
    return redirect('/');
});