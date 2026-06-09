<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    private $apiUrl = 'http://localhost:8000/api';

    public function index()
    {
        $token = Session::get('token');
        $user = Session::get('user');
        
        if (!$token || !$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/transactions');
            $transactions = $response->successful() ? ($response->json()['data'] ?? []) : [];
            
            // Filter transaksi berdasarkan user jika customer
            if ($user['role'] == 'customer') {
                $transactions = array_filter($transactions, function($transaction) use ($user) {
                    return $transaction['user_id'] == $user['id'];
                });
            }
            
            return view('orders.index', [
                'transactions' => $transactions,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return view('orders.index', [
                'transactions' => [],
                'user' => $user
            ]);
        }
    }

    public function show($id)
    {
        $token = Session::get('token');
        $user = Session::get('user');
        
        if (!$token || !$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/transactions/' . $id);
            $transaction = $response->successful() ? ($response->json()['data'] ?? null) : null;
            
            if (!$transaction) {
                return redirect()->route('orders.index')->with('error', 'Transaksi tidak ditemukan');
            }
            
            // Cek akses: customer hanya bisa lihat transaksi sendiri
            if ($user['role'] == 'customer' && $transaction[0]['user_id'] != $user['id']) {
                return redirect()->route('orders.index')->with('error', 'Akses ditolak');
            }
            
            return view('orders.show', [
                'transaction' => $transaction,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return redirect()->route('orders.index')->with('error', 'Gagal mengambil detail transaksi');
        }
    }
}