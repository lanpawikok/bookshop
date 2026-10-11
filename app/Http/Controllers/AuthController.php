<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    private $apiUrl = 'http://localhost:8000/api';

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        try {
            $response = Http::post($this->apiUrl . '/login', [
                'email' => $request->email,
                'password' => $request->password
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // Regenerate session to prevent session fixation
                Session::regenerate();

                Session::put('token', $data['token']);
                Session::put('user', $data['user']);
                // Set token expiry to 24 hours from now
                Session::put('token_expiry', now()->addHours(24)->timestamp);

                // Redirect berdasarkan role
                if ($data['user']['role'] == 'customer') {
                    return redirect()->route('home')->with('success', 'Login berhasil!');
                } else {
                    return redirect()->route('dashboard')->with('success', 'Login berhasil!');
                }
            }

            return back()->with('error', 'Email atau password salah');
        } catch (\Exception $e) {
            \Log::error('Auth login error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Server error');
        }
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        try {
            $response = Http::post($this->apiUrl . '/register', [
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => 'customer'
            ]);

            if ($response->successful()) {
                return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
            }

            return back()->with('error', 'Registrasi gagal');
        } catch (\Exception $e) {
            \Log::error('Auth register error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Server error');
        }
    }

    public function logout()
    {
        Session::forget('token');
        Session::forget('user');
        Session::forget('cart');
        return redirect()->route('home');
    }
}