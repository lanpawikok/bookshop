<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    private $apiUrl = 'http://localhost:8000/api';

    public function index(Request $request)
    {
        try {
            $categoryId = $request->get('category');
            
            // Ambil buku berdasarkan kategori jika ada
            if ($categoryId) {
                $response = Http::get($this->apiUrl . '/public/books?category_id=' . $categoryId);
            } else {
                $response = Http::get($this->apiUrl . '/public/books');
            }
            
            $books = $response->successful() ? ($response->json()['data'] ?? []) : [];
            
            // Ambil kategori untuk filter
            $catResponse = Http::get($this->apiUrl . '/public/categories');
            $categories = $catResponse->successful() ? ($catResponse->json()['data'] ?? []) : [];
            
            // Hitung cart
            $cart = Session::get('cart', []);
            $cartCount = array_sum(array_column($cart, 'quantity'));
            
            return view('home', [
                'books' => $books,
                'categories' => $categories,
                'cartCount' => $cartCount,
                'user' => Session::get('user')
            ]);
        } catch (\Exception $e) {
            return view('home', [
                'books' => [],
                'categories' => [],
                'cartCount' => 0,
                'user' => null
            ]);
        }
    }

    public function productDetail($id)
    {
        try {
            $response = Http::get($this->apiUrl . '/public/books/' . $id);
            $book = $response->successful() ? ($response->json()['data'] ?? null) : null;
            
            if (!$book) {
                abort(404);
            }
            
            $cart = Session::get('cart', []);
            $cartCount = array_sum(array_column($cart, 'quantity'));
            
            return view('product-detail', [
                'book' => $book,
                'cartCount' => $cartCount,
                'user' => Session::get('user')
            ]);
        } catch (\Exception $e) {
            abort(404);
        }
    }
}