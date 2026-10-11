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
    // Auth (rate limited: 5 attempts per minute)
    Route::post('/login', [ApiController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [ApiController::class, 'register'])->middleware('throttle:5,1');
    Route::get('/check-login', function() {
        $user = session('user');
        return response()->json(['logged_in' => !empty($user)]);
    });

    // Public routes (no auth required)
    Route::get('/public/books', [ApiController::class, 'getBooks']);
    Route::get('/public/books/{id}', [ApiController::class, 'getBook']);
    Route::get('/public/categories', [ApiController::class, 'getCategories']);

    // Protected routes (require authentication)
    Route::middleware('api.authorize')->group(function () {
        // Upload routes
        Route::post('/upload-avatar', [ApiController::class, 'uploadAvatar']);
        Route::post('/upload-cover', [ApiController::class, 'uploadCover']);

        // Profile
        Route::put('/profile/update', [ApiController::class, 'updateProfile']);
        Route::put('/profile/change-password', [ApiController::class, 'changePassword']);

        // Books (admin/cashier)
        Route::post('/books', [ApiController::class, 'storeBook'])->middleware('api.authorize:admin,cashier');
        Route::put('/books/{id}', [ApiController::class, 'updateBook'])->middleware('api.authorize:admin,cashier');
        Route::delete('/books/{id}', [ApiController::class, 'deleteBook'])->middleware('api.authorize:admin,cashier');
        Route::get('/books', [ApiController::class, 'getBooks']);

        // Categories (admin/cashier)
        Route::get('/categories', [ApiController::class, 'getCategories']);
        Route::post('/categories', [ApiController::class, 'storeCategory'])->middleware('api.authorize:admin,cashier');
        Route::put('/categories/{id}', [ApiController::class, 'updateCategory'])->middleware('api.authorize:admin,cashier');
        Route::delete('/categories/{id}', [ApiController::class, 'deleteCategory'])->middleware('api.authorize:admin,cashier');

        // Publishers (admin/cashier)
        Route::get('/publishers', [ApiController::class, 'getPublishers']);
        Route::post('/publishers', [ApiController::class, 'storePublisher'])->middleware('api.authorize:admin,cashier');
        Route::put('/publishers/{id}', [ApiController::class, 'updatePublisher'])->middleware('api.authorize:admin,cashier');
        Route::delete('/publishers/{id}', [ApiController::class, 'deletePublisher'])->middleware('api.authorize:admin,cashier');

        // Customers (admin/cashier)
        Route::get('/customers', [ApiController::class, 'getCustomers'])->middleware('api.authorize:admin,cashier');
        Route::post('/customers', [ApiController::class, 'storeCustomer'])->middleware('api.authorize:admin,cashier');
        Route::put('/customers/{id}', [ApiController::class, 'updateCustomer'])->middleware('api.authorize:admin,cashier');
        Route::delete('/customers/{id}', [ApiController::class, 'deleteCustomer'])->middleware('api.authorize:admin,cashier');

        // Transactions
        Route::post('/transactions', [ApiController::class, 'storeTransaction']);
        Route::get('/transactions', [ApiController::class, 'getTransactions']);
        Route::get('/transactions/{id}', [ApiController::class, 'getTransaction']);
        Route::put('/transactions/{id}/status', [ApiController::class, 'updateTransactionStatus'])->middleware('api.authorize:admin,cashier');

        // Dashboard & Chart (admin/cashier)
        Route::get('/dashboard/stats', [ApiController::class, 'getDashboardStats'])->middleware('api.authorize:admin,cashier');
        Route::get('/chart/sales', [ApiController::class, 'getChartData'])->middleware('api.authorize:admin,cashier');

        // Export (admin/cashier)
        Route::get('/export-excel', [ApiController::class, 'exportExcel'])->middleware('throttle:20,1', 'api.authorize:admin,cashier')->name('api.export.excel');
        Route::get('/export-pdf', [ApiController::class, 'exportPdf'])->middleware('throttle:20,1', 'api.authorize:admin,cashier')->name('api.export.pdf');
        Route::get('/export/transactions', [ApiController::class, 'exportTransactions'])->middleware('throttle:20,1', 'api.authorize:admin,cashier');
    });
});

// ==================== FALLBACK ROUTE ====================
Route::fallback(function () {
    return redirect('/');
});