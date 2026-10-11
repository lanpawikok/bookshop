<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    private $apiUrl = 'http://localhost:8000/api';

    public function index()
    {
        $cart = Session::get('cart', []);
        $user = Session::get('user');
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('checkout', [
            'cart' => $cart,
            'total' => $total,
            'user' => $user
        ]);
    }

    public function process(Request $request)
    {
        $cart = Session::get('cart', []);
        $user = Session::get('user');
        $token = Session::get('token');

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
        }

        // Validate request input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500'
        ]);

        try {
            // Verify cart items dari backend sebelum checkout
            $verifiedTotal = 0;
            foreach ($cart as $item) {
                $bookResponse = Http::get($this->apiUrl . '/public/books/' . $item['id']);
                $book = $bookResponse->successful() ? ($bookResponse->json()['data'] ?? null) : null;

                if (!$book) {
                    return redirect()->back()->with('error', 'Buku dalam keranjang tidak ditemukan');
                }

                // Verify harga belum berubah lebih dari 20% (anti manipulation)
                $priceDiff = abs($book['price'] - $item['price']) / $book['price'] * 100;
                if ($priceDiff > 20) {
                    \Log::warning('Cart price manipulation attempt', [
                        'user_id' => $user['id'] ?? null,
                        'book_id' => $item['id'],
                        'cart_price' => $item['price'],
                        'current_price' => $book['price']
                    ]);
                    return redirect()->back()->with('error', 'Harga buku telah berubah, silakan refresh keranjang');
                }

                $verifiedTotal += $book['price'] * $item['quantity'];
            }

            // Buat customer
            $customerResponse = Http::withToken($token)->post($this->apiUrl . '/customers', [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address
            ]);

            if (!$customerResponse->successful()) {
                \Log::error('Checkout customer creation failed', ['response' => $customerResponse->body()]);
                return redirect()->back()->with('error', 'Gagal menyimpan data customer');
            }

            $customerData = $customerResponse->json();
            $customerId = $customerData['data']['id'] ?? null;

            if (!$customerId) {
                return redirect()->back()->with('error', 'Invalid customer data');
            }

            // Siapkan items dari cart
            $items = [];
            foreach ($cart as $item) {
                $items[] = [
                    'book_id' => (int)$item['id'],
                    'quantity' => (int)$item['quantity']
                ];
            }

            // Buat transaksi
            $transactionResponse = Http::withToken($token)->post($this->apiUrl . '/transactions', [
                'customer_id' => (int)$customerId,
                'items' => $items
            ]);

            if ($transactionResponse->successful()) {
                // Kosongkan cart
                Session::forget('cart');
                return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat!');
            } else {
                \Log::error('Checkout transaction creation failed', ['response' => $transactionResponse->body()]);
                return redirect()->back()->with('error', 'Gagal membuat transaksi');
            }

        } catch (\Exception $e) {
            \Log::error('Checkout process error', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Terjadi kesalahan pada sistem');
        }
    }
}