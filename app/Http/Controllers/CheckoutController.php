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
        
        try {
            // Buat customer dulu
            $customerResponse = Http::withToken($token)->post($this->apiUrl . '/customers', [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address
            ]);
            
            if (!$customerResponse->successful()) {
                return redirect()->back()->with('error', 'Gagal menyimpan data customer: ' . $customerResponse->body());
            }
            
            $customerData = $customerResponse->json();
            $customerId = $customerData['data']['id'];
            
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
                $errorMsg = $transactionResponse->json()['message'] ?? 'Gagal membuat transaksi';
                return redirect()->back()->with('error', $errorMsg);
            }
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}