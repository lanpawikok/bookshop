<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ApiController extends Controller
{
    private $apiUrl = 'http://localhost:8000/api';

    // ==================== AUTH ====================
    public function login(Request $request)
    {
        try {
            $response = Http::post($this->apiUrl . '/auth/login', [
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

                if (isset($data['user']['profile_photo']) && $data['user']['profile_photo']) {
                    Session::put('profile_photo', $data['user']['profile_photo']);
                } else {
                    Session::forget('profile_photo');
                }

                if (isset($data['user']['cover_photo']) && $data['user']['cover_photo']) {
                    Session::put('cover_photo', $data['user']['cover_photo']);
                } else {
                    Session::forget('cover_photo');
                }

                return response()->json(['success' => true, 'redirect' => '/']);
            }

            return response()->json(['success' => false, 'message' => 'Invalid credentials']);
        } catch (\Exception $e) {
            \Log::error('Login error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error']);
        }
    }

    public function register(Request $request)
    {
        try {
            $response = Http::post($this->apiUrl . '/auth/register', [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'role' => 'customer'
            ]);

            if ($response->successful()) {
                return response()->json(['success' => true, 'message' => 'Registration successful']);
            }

            return response()->json(['success' => false, 'message' => 'Registration failed']);
        } catch (\Exception $e) {
            \Log::error('Register error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error']);
        }
    }

    // ==================== BOOKS ====================
    public function getBooks()
    {
        $token = Session::get('token');
        $response = Http::withToken($token)->get($this->apiUrl . '/books');
        return response()->json($response->json());
    }

    public function getBook($id)
    {
        $token = Session::get('token');
        $response = Http::withToken($token)->get($this->apiUrl . '/books/' . $id);
        return response()->json($response->json(), $response->status());
    }

    public function storeBook(Request $request)
    {
        $token = Session::get('token');

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $extension = $file->getClientOriginalExtension();

            // Validate file
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 10 * 1024 * 1024; // 10MB

            if (!in_array(strtolower($extension), $allowed_extensions)) {
                return response()->json(['success' => false, 'message' => 'File type not allowed'], 400);
            }

            if ($file->getSize() > $max_size) {
                return response()->json(['success' => false, 'message' => 'File too large'], 400);
            }

            if (!in_array($file->getMimeType(), $allowed_mimes)) {
                return response()->json(['success' => false, 'message' => 'Invalid file type'], 400);
            }

            $response = Http::withToken($token)
                ->attach('cover_image', file_get_contents($file), $file->getClientOriginalName())
                ->post($this->apiUrl . '/books', $request->except('cover_image'));
        } else {
            $response = Http::withToken($token)->post($this->apiUrl . '/books', $request->all());
        }

        return response()->json($response->json(), $response->status());
    }

    public function updateBook(Request $request, $id)
    {
        $token = Session::get('token');

        // Validate ID is numeric
        if (!is_numeric($id) || $id <= 0) {
            return response()->json(['success' => false, 'message' => 'Invalid book ID'], 400);
        }

        if ($request->has('delete_cover') && $request->delete_cover == '1') {
            $request->merge(['cover_image' => null]);
        }

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $extension = $file->getClientOriginalExtension();

            // Validate file
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 10 * 1024 * 1024; // 10MB

            if (!in_array(strtolower($extension), $allowed_extensions)) {
                return response()->json(['success' => false, 'message' => 'File type not allowed'], 400);
            }

            if ($file->getSize() > $max_size) {
                return response()->json(['success' => false, 'message' => 'File too large'], 400);
            }

            if (!in_array($file->getMimeType(), $allowed_mimes)) {
                return response()->json(['success' => false, 'message' => 'Invalid file type'], 400);
            }

            $response = Http::withToken($token)
                ->attach('cover_image', file_get_contents($file), $file->getClientOriginalName())
                ->post($this->apiUrl . '/books/' . $id . '?_method=PUT', $request->except('cover_image', '_method'));
        } else {
            $response = Http::withToken($token)->put($this->apiUrl . '/books/' . $id, $request->except('_method', 'delete_cover'));
        }

        return response()->json($response->json(), $response->status());
    }

    public function deleteBook($id)
    {
        // Validate ID is numeric
        if (!is_numeric($id) || $id <= 0) {
            return response()->json(['success' => false, 'message' => 'Invalid book ID'], 400);
        }

        $token = Session::get('token');
        $response = Http::withToken($token)->delete($this->apiUrl . '/books/' . $id);
        return response()->json($response->json(), $response->status());
    }

    // ==================== CATEGORIES ====================
    public function getCategories()
    {
        $token = Session::get('token');
        $response = Http::withToken($token)->get($this->apiUrl . '/categories');
        return response()->json($response->json());
    }

    public function storeCategory(Request $request)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->post($this->apiUrl . '/categories', [
                'name' => $request->name,
                'description' => $request->description
            ]);

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Store category error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function updateCategory(Request $request, $id)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->put($this->apiUrl . '/categories/' . $id, $request->all());
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Update category error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function deleteCategory($id)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->delete($this->apiUrl . '/categories/' . $id);
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Delete category error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // ==================== PUBLISHERS ====================
    public function getPublishers()
    {
        $token = Session::get('token');
        $response = Http::withToken($token)->get($this->apiUrl . '/publishers');
        return response()->json($response->json());
    }

    public function storePublisher(Request $request)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->post($this->apiUrl . '/publishers', [
                'name' => $request->name,
                'address' => $request->address,
                'phone' => $request->phone,
                'email' => $request->email
            ]);

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Store publisher error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function updatePublisher(Request $request, $id)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->put($this->apiUrl . '/publishers/' . $id, $request->all());
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Update publisher error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function deletePublisher($id)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->delete($this->apiUrl . '/publishers/' . $id);
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Delete publisher error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // ==================== CUSTOMERS ====================
    public function getCustomers()
    {
        $token = Session::get('token');
        $response = Http::withToken($token)->get($this->apiUrl . '/customers');
        return response()->json($response->json());
    }

    public function storeCustomer(Request $request)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->post($this->apiUrl . '/customers', [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address
            ]);

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Store customer error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function updateCustomer(Request $request, $id)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->put($this->apiUrl . '/customers/' . $id, $request->all());
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Update customer error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function deleteCustomer($id)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->delete($this->apiUrl . '/customers/' . $id);
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Delete customer error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // ==================== TRANSACTIONS ====================
    public function storeTransaction(Request $request)
    {
        $token = Session::get('token');
        $response = Http::withToken($token)->post($this->apiUrl . '/transactions', $request->all());
        return response()->json($response->json(), $response->status());
    }

    public function getTransactions()
    {
        $token = Session::get('token');
        $response = Http::withToken($token)->get($this->apiUrl . '/transactions');
        return response()->json($response->json());
    }

    public function getTransaction($id)
    {
        $token = Session::get('token');
        $response = Http::withToken($token)->get($this->apiUrl . '/transactions/' . $id);
        return response()->json($response->json(), $response->status());
    }

    public function updateTransactionStatus(Request $request, $id)
    {
        $token = Session::get('token');

        try {
            $response = Http::withToken($token)->put($this->apiUrl . '/transactions/' . $id . '/status', [
                'status' => $request->status
            ]);

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => $response->json()['message'] ?? 'Update failed'
                ], $response->status());
            }

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            \Log::error('Update transaction status error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Server error'
            ], 500);
        }
    }

    // ==================== DASHBOARD & CHART ====================
    public function getDashboardStats()
    {
        $token = Session::get('token');
        $response = Http::withToken($token)->get($this->apiUrl . '/dashboard/stats');
        return response()->json($response->json());
    }

    public function getChartData()
    {
        $token = Session::get('token');
        
        try {
            $response = Http::withToken($token)->get($this->apiUrl . '/transactions');
            
            if ($response->successful()) {
                $transactions = $response->json()['data'] ?? [];
                
                $monthlyData = [];
                $monthlyCounts = [];
                
                foreach ($transactions as $transaction) {
                    $monthName = date('M', strtotime($transaction['created_at']));
                    $year = date('Y', strtotime($transaction['created_at']));
                    $key = $year . '-' . $monthName;
                    
                    if (!isset($monthlyData[$key])) {
                        $monthlyData[$key] = 0;
                        $monthlyCounts[$key] = 0;
                    }
                    
                    if ($transaction['status'] == 'paid') {
                        $monthlyData[$key] += $transaction['total_amount'];
                    }
                    $monthlyCounts[$key] += 1;
                }
                
                $monthsOrder = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                $labels = [];
                $sales = [];
                $counts = [];
                
                $currentMonth = (int)date('n');
                for ($i = 5; $i >= 0; $i--) {
                    $monthIndex = $currentMonth - $i;
                    if ($monthIndex <= 0) $monthIndex += 12;
                    $monthName = $monthsOrder[$monthIndex - 1];
                    $year = date('Y');
                    if ($monthIndex > $currentMonth) $year = date('Y', strtotime('-1 year'));
                    $key = $year . '-' . $monthName;
                    
                    $labels[] = $monthName;
                    $sales[] = $monthlyData[$key] ?? 0;
                    $counts[] = $monthlyCounts[$key] ?? 0;
                }
                
                return response()->json([
                    'labels' => $labels,
                    'data' => $sales,
                    'counts' => $counts
                ]);
            }
            
            return response()->json([
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                'data' => [0, 0, 0, 0, 0, 0],
                'counts' => [0, 0, 0, 0, 0, 0]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                'data' => [0, 0, 0, 0, 0, 0],
                'counts' => [0, 0, 0, 0, 0, 0]
            ]);
        }
    }

    // ==================== EXPORT ====================
    public function exportExcel(Request $request)
    {
        $token = Session::get('token');

        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $status = $request->get('status');

        $url = $this->apiUrl . '/export/excel';
        $params = [];
        if ($startDate) $params['start_date'] = $startDate;
        if ($endDate) $params['end_date'] = $endDate;
        if ($status && $status !== 'all') $params['status'] = $status;

        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        try {
            $response = Http::withToken($token)->get($url);

            if ($response->failed()) {
                return response()->json(['success' => false, 'message' => 'Export failed'], 500);
            }

            $content = $response->body();
            $filename = 'transactions_' . date('Y-m-d_His') . '.csv';

            return response($content, 200)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {
            \Log::error('Export excel error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Export failed'], 500);
        }
    }

    public function exportPdf(Request $request)
    {
        $token = Session::get('token');

        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $status = $request->get('status');

        // Validate date format
        if ($startDate && !strtotime($startDate)) {
            return response()->json(['success' => false, 'message' => 'Invalid start date'], 400);
        }

        if ($endDate && !strtotime($endDate)) {
            return response()->json(['success' => false, 'message' => 'Invalid end date'], 400);
        }

        // Validate status enum
        $allowed_statuses = ['paid', 'pending', 'cancelled'];
        if ($status && $status !== 'all' && !in_array($status, $allowed_statuses)) {
            return response()->json(['success' => false, 'message' => 'Invalid status'], 400);
        }

        $url = $this->apiUrl . '/export/pdf';
        $params = [];
        if ($startDate) $params['start_date'] = $startDate;
        if ($endDate) $params['end_date'] = $endDate;
        if ($status && $status !== 'all') $params['status'] = $status;

        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        try {
            $response = Http::withToken($token)->get($url);

            if ($response->failed()) {
                return response()->json(['success' => false, 'message' => 'Export failed'], 500);
            }

            $content = $response->body();
            $filename = 'transactions_' . date('Y-m-d_His') . '.pdf';

            return response($content, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {
            \Log::error('Export pdf error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Export failed'], 500);
        }
    }

    // ==================== CART ====================
    public function getCartCount()
    {
        $cart = Session::get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));
        return response()->json(['count' => $cartCount]);
    }

    public function clearCart()
    {
        Session::forget('cart');
        return response()->json(['success' => true, 'message' => 'Cart cleared']);
    }

    // ==================== PROFILE ====================
    public function updateProfile(Request $request)
    {
        $user = Session::get('user');
        $token = Session::get('token');

        if (!$user || !$token) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500'
        ]);

        try {
            $response = Http::withToken($token)->put($this->apiUrl . '/user/profile', [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // Update session with new user data
                $user['name'] = $request->name;
                $user['email'] = $request->email;
                $user['phone'] = $request->phone;
                $user['address'] = $request->address;

                Session::put('user', $user);

                return response()->json(['success' => true, 'message' => 'Profil berhasil diperbarui']);
            }

            \Log::error('Profile update failed', ['response' => $response->body()]);
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui profil'], 500);
        } catch (\Exception $e) {
            \Log::error('Profile update error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    public function changePassword(Request $request)
    {
        $user = Session::get('user');
        $token = Session::get('token');

        if (!$user || !$token) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        // Validate input
        $request->validate([
            'old_password' => 'required|string|min:6',
            'new_password' => 'required|string|min:6|different:old_password'
        ]);

        try {
            // Call backend API to change password
            $response = Http::withToken($token)->put($this->apiUrl . '/user/change-password', [
                'old_password' => $request->old_password,
                'new_password' => $request->new_password
            ]);

            if ($response->successful()) {
                return response()->json(['success' => true, 'message' => 'Password berhasil diubah']);
            }

            // Check if password lama salah
            $responseData = $response->json();
            if ($response->status() === 401 || $response->status() === 422) {
                return response()->json([
                    'success' => false,
                    'message' => $responseData['message'] ?? 'Password lama tidak sesuai'
                ], $response->status());
            }

            \Log::error('Password change failed', ['response' => $response->body()]);
            return response()->json(['success' => false, 'message' => 'Gagal mengubah password'], 500);
        } catch (\Exception $e) {
            \Log::error('Password change error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // ==================== UPLOAD AVATAR & COVER ====================
    {
        $user = Session::get('user');
        $token = Session::get('token');

        if (!$user || !$token) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $extension = $file->getClientOriginalExtension();

            // Validate file
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB

            if (!in_array(strtolower($extension), $allowed_extensions)) {
                return response()->json(['success' => false, 'message' => 'File type not allowed'], 400);
            }

            if ($file->getSize() > $max_size) {
                return response()->json(['success' => false, 'message' => 'File too large'], 400);
            }

            if (!in_array($file->getMimeType(), $allowed_mimes)) {
                return response()->json(['success' => false, 'message' => 'Invalid file type'], 400);
            }

            $filename = 'user_' . $user['id'] . '_' . time() . '.' . $extension;

            $path = public_path('uploads/profiles');
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

            // Hapus file lama jika ada
            $oldFile = $user['profile_photo'] ?? null;
            if ($oldFile && file_exists($path . '/' . $oldFile)) {
                unlink($path . '/' . $oldFile);
            }

            $file->move($path, $filename);

            try {
                $response = Http::withToken($token)
                    ->attach('profile_photo', file_get_contents($path . '/' . $filename), $filename)
                    ->post($this->apiUrl . '/user/upload-profile');

                if ($response->successful()) {
                    Session::put('profile_photo', $filename);
                    $user['profile_photo'] = $filename;
                    Session::put('user', $user);
                    return response()->json(['success' => true, 'filename' => $filename]);
                } else {
                    return response()->json(['success' => false, 'message' => 'Upload failed'], 500);
                }
            } catch (\Exception $e) {
                \Log::error('Upload avatar error', ['error' => $e->getMessage()]);
                return response()->json(['success' => false, 'message' => 'Upload failed'], 500);
            }
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    public function uploadCover(Request $request)
    {
        $user = Session::get('user');
        $token = Session::get('token');

        if (!$user || !$token) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $extension = $file->getClientOriginalExtension();

            // Validate file
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB

            if (!in_array(strtolower($extension), $allowed_extensions)) {
                return response()->json(['success' => false, 'message' => 'File type not allowed'], 400);
            }

            if ($file->getSize() > $max_size) {
                return response()->json(['success' => false, 'message' => 'File too large'], 400);
            }

            if (!in_array($file->getMimeType(), $allowed_mimes)) {
                return response()->json(['success' => false, 'message' => 'Invalid file type'], 400);
            }

            $filename = 'cover_' . $user['id'] . '_' . time() . '.' . $extension;

            $path = public_path('uploads/covers');
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

            // Hapus file lama jika ada
            $oldFile = $user['cover_photo'] ?? null;
            if ($oldFile && file_exists($path . '/' . $oldFile)) {
                unlink($path . '/' . $oldFile);
            }

            $file->move($path, $filename);

            try {
                $response = Http::withToken($token)
                    ->attach('cover_photo', file_get_contents($path . '/' . $filename), $filename)
                    ->post($this->apiUrl . '/user/upload-cover');

                if ($response->successful()) {
                    Session::put('cover_photo', $filename);
                    $user['cover_photo'] = $filename;
                    Session::put('user', $user);
                    return response()->json(['success' => true, 'filename' => $filename]);
                } else {
                    return response()->json(['success' => false, 'message' => 'Upload failed'], 500);
                }
            } catch (\Exception $e) {
                \Log::error('Upload cover error', ['error' => $e->getMessage()]);
                return response()->json(['success' => false, 'message' => 'Upload failed'], 500);
            }
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }
}                                           