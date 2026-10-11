<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class PageController extends Controller
{
    private $apiUrl = 'http://localhost:8000/api';

    // ==================== DASHBOARD ====================
    public function dashboard()
    {
        $user = Session::get('user');
        $token = Session::get('token');

        if (!$user || !$token || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        try {
            $booksResponse = Http::withToken($token)->get($this->apiUrl . '/books');
            $transactionsResponse = Http::withToken($token)->get($this->apiUrl . '/transactions');
            $customersResponse = Http::withToken($token)->get($this->apiUrl . '/customers');

            $books = $booksResponse->successful() ? ($booksResponse->json()['data'] ?? []) : [];
            $transactions = $transactionsResponse->successful() ? ($transactionsResponse->json()['data'] ?? []) : [];
            $customers = $customersResponse->successful() ? ($customersResponse->json()['data'] ?? []) : [];

            $totalBooks = count($books);
            $totalTransactions = count($transactions);
            $totalCustomers = count($customers);

        } catch (\Exception $e) {
            $totalBooks = 0;
            $totalTransactions = 0;
            $totalCustomers = 0;
        }

        return view('dashboard', [
            'totalBooks' => $totalBooks,
            'totalTransactions' => $totalTransactions,
            'totalCustomers' => $totalCustomers,
            'user' => $user
        ]);
    }

    // ==================== AUTH ====================
    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function logout()
    {
        Session::forget('token');
        Session::forget('user');
        Session::forget('cart');
        return redirect()->route('login')->with('success', 'Berhasil logout');
    }

    // ==================== BOOKS ====================
    public function books()
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/books');
            $books = $response->successful() ? ($response->json()['data'] ?? []) : [];

            return view('books.index', [
                'books' => $books,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return view('books.index', [
                'books' => [],
                'user' => $user
            ]);
        }
    }

    public function bookCreate()
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        try {
            $categoriesResponse = Http::withToken($token)->get($this->apiUrl . '/categories');
            $publishersResponse = Http::withToken($token)->get($this->apiUrl . '/publishers');

            $categories = $categoriesResponse->successful() ? ($categoriesResponse->json()['data'] ?? []) : [];
            $publishers = $publishersResponse->successful() ? ($publishersResponse->json()['data'] ?? []) : [];

            return view('books.form', [
                'categories' => $categories,
                'publishers' => $publishers,
                'book' => null,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return view('books.form', [
                'categories' => [],
                'publishers' => [],
                'book' => null,
                'user' => $user
            ]);
        }
    }

    public function bookEdit($id)
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        try {
            $bookResponse = Http::withToken($token)->get($this->apiUrl . '/books/' . $id);
            $categoriesResponse = Http::withToken($token)->get($this->apiUrl . '/categories');
            $publishersResponse = Http::withToken($token)->get($this->apiUrl . '/publishers');

            $book = $bookResponse->successful() ? ($bookResponse->json()['data'] ?? []) : [];
            $categories = $categoriesResponse->successful() ? ($categoriesResponse->json()['data'] ?? []) : [];
            $publishers = $publishersResponse->successful() ? ($publishersResponse->json()['data'] ?? []) : [];

            return view('books.form', [
                'book' => $book,
                'categories' => $categories,
                'publishers' => $publishers,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return redirect()->route('books.index')->with('error', 'Book not found');
        }
    }

    // ==================== CATEGORIES ====================
    public function categories()
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/categories');
            $categories = $response->successful() ? ($response->json()['data'] ?? []) : [];

            return view('admin.categories.index', [
                'categories' => $categories,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return view('admin.categories.index', [
                'categories' => [],
                'user' => $user
            ]);
        }
    }

    public function categoryCreate()
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        return view('admin.categories.form', [
            'category' => null,
            'user' => $user
        ]);
    }

    public function categoryEdit($id)
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/categories/' . $id);
            $category = $response->successful() ? ($response->json()['data'] ?? []) : null;

            if (!$category) {
                return redirect()->route('categories.index')->with('error', 'Category not found');
            }

            return view('admin.categories.form', [
                'category' => $category,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return redirect()->route('categories.index')->with('error', 'Error loading category');
        }
    }

    // ==================== PUBLISHERS ====================
    public function publishers()
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/publishers');
            $publishers = $response->successful() ? ($response->json()['data'] ?? []) : [];

            return view('admin.publishers.index', [
                'publishers' => $publishers,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return view('admin.publishers.index', [
                'publishers' => [],
                'user' => $user
            ]);
        }
    }

    public function publisherCreate()
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        return view('admin.publishers.form', [
            'publisher' => null,
            'user' => $user
        ]);
    }

    public function publisherEdit($id)
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/publishers/' . $id);
            $publisher = $response->successful() ? ($response->json()['data'] ?? []) : null;

            if (!$publisher) {
                return redirect()->route('publishers.index')->with('error', 'Publisher not found');
            }

            return view('admin.publishers.form', [
                'publisher' => $publisher,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return redirect()->route('publishers.index')->with('error', 'Error loading publisher');
        }
    }

    // ==================== TRANSACTIONS ====================
    public function transactions()
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/transactions');
            $transactions = $response->successful() ? ($response->json()['data'] ?? []) : [];

            return view('transactions.index', [
                'transactions' => $transactions,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return view('transactions.index', [
                'transactions' => [],
                'user' => $user
            ]);
        }
    }

    public function transactionCreate()
    {
        $token = Session::get('token');
        $user = Session::get('user');

        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        try {
            $booksResponse = Http::withToken($token)->get($this->apiUrl . '/books');
            $customersResponse = Http::withToken($token)->get($this->apiUrl . '/customers');

            $books = $booksResponse->successful() ? ($booksResponse->json()['data'] ?? []) : [];
            $customers = $customersResponse->successful() ? ($customersResponse->json()['data'] ?? []) : [];

            return view('transactions.create', [
                'books' => $books,
                'customers' => $customers,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return view('transactions.create', [
                'books' => [],
                'customers' => [],
                'user' => $user
            ]);
        }
    }

    // ==================== ADMIN TRANSACTIONS ====================
    public function adminTransactions()
    {
        $token = Session::get('token');
        $user = Session::get('user');
        
        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }
        
        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/transactions');
            $transactions = $response->successful() ? ($response->json()['data'] ?? []) : [];
            
            return view('admin.transactions.index', [
                'transactions' => $transactions,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return view('admin.transactions.index', [
                'transactions' => [],
                'user' => $user
            ]);
        }
    }

    // ==================== EXPORT & CHART ====================
    public function export()
    {
        $user = Session::get('user');

        if (!$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        return view('export', ['user' => $user]);
    }

    public function chart()
    {
        $user = Session::get('user');

        if (!$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }

        return view('chart', ['user' => $user]);
    }

    // ==================== PROFILE & WISHLIST ====================
    public function profile()
    {
        $user = Session::get('user');
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        return view('profile', ['user' => $user]);
    }

    public function wishlist()
    {
        $user = Session::get('user');
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        return view('wishlist', ['user' => $user]);
    }

    public function adminTransactionShow($id)
    {
        $token = Session::get('token');
        $user = Session::get('user');
        
        if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) {
            return redirect()->route('login');
        }
        
        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/transactions/' . $id);
            $transaction = $response->successful() ? ($response->json()['data'] ?? null) : null;
            
            if (!$transaction) {
                return redirect()->route('admin.transactions')->with('error', 'Transaksi tidak ditemukan');
            }
            
            return view('admin.transactions.show', [
                'transaction' => $transaction,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return redirect()->route('admin.transactions')->with('error', 'Error loading transaction');
        }
    }
}