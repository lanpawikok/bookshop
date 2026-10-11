<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    private $apiUrl = 'http://localhost:8000/api';

    public function index()
    {
        // Cek apakah user sudah login
        $user = Session::get('user');
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        $cart = Session::get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        $cartCount = array_sum(array_column($cart, 'quantity'));
        
        return view('cart', [
            'cart' => $cart,
            'total' => $total,
            'cartCount' => $cartCount,
            'user' => $user
        ]);
    }

    public function add(Request $request)
    {
        // Cek apakah user sudah login
        $user = Session::get('user');
        if (!$user) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu', 'redirect' => '/login'], 401);
            }
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk menambahkan ke keranjang');
        }

        $request->validate([
            'book_id' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1|max:100'
        ]);

        try {
            $response = Http::get($this->apiUrl . '/public/books/' . $request->book_id);
            $book = $response->successful() ? ($response->json()['data'] ?? null) : null;

            if (!$book) {
                return redirect()->back()->with('error', 'Buku tidak ditemukan');
            }

            $cart = Session::get('cart', []);

            if (isset($cart[$request->book_id])) {
                $cart[$request->book_id]['quantity'] += $request->quantity;
            } else {
                $cart[$request->book_id] = [
                    'id' => $book['id'],
                    'title' => $book['title'],
                    'price' => $book['price'],
                    'quantity' => $request->quantity,
                    'cover_image' => $book['cover_image'] ?? null
                ];
            }

            Session::put('cart', $cart);

            if ($request->ajax()) {
                $cartCount = array_sum(array_column($cart, 'quantity'));
                return response()->json(['success' => true, 'message' => 'Buku ditambahkan ke keranjang', 'cartCount' => $cartCount]);
            }

            return redirect()->route('cart.index')->with('success', 'Buku ditambahkan ke keranjang');
        } catch (\Exception $e) {
            \Log::error('Add to cart error', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menambahkan ke keranjang');
        }
    }

    public function update(Request $request, $id)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui');
    }

    public function remove($id)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang');
    }

    public function clear()
    {
        Session::forget('cart');
        return response()->json(['success' => true, 'message' => 'Cart cleared']);
    }
}