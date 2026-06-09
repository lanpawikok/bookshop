<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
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
        
        // Siapkan items untuk API
        $items = [];
        foreach ($cart as $item) {
            $items[] = [
                'book_id' => $item['id'],
                'quantity' => $item['quantity']
            ];
        }
        
        // Cari atau buat customer
        try {
            // Cari customer berdasarkan email user
            $customerResponse = Http::withToken($token)->get('http://localhost:8000/api/customers');
            $customers = $customerResponse->successful() ? ($customerResponse->json()['data'] ?? []) : [];
            
            $customer = null;
            foreach ($customers as $c) {
                if ($c['email'] == $user['email']) {
                    $customer = $c;
                    break;
                }
            }
            
            // Jika belum ada, buat customer baru
            if (!$customer) {
                $createCustomer = Http::withToken($token)->post('http://localhost:8000/api/customers', [
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'phone' => $request->phone ?? '',
                    'address' => $request->address ?? ''
                ]);
                
                if ($createCustomer->successful()) {
                    $customer = $createCustomer->json()['data'];
                }
            }
            
            // Proses transaksi
            $transactionResponse = Http::withToken($token)->post('http://localhost:8000/api/transactions', [
                'customer_id' => $customer['id'],
                'items' => $items
            ]);
            
            if ($transactionResponse->successful()) {
                // Kosongkan keranjang
                Session::forget('cart');
                
                return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat!');
            }
            
            return redirect()->back()->with('error', 'Gagal memproses pesanan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}