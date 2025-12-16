<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Dùng Facades Auth

class AdminLoginController extends Controller
{
    /**
     * Hiển thị form đăng nhập Admin
     */
    public function showLoginForm()
    {
        return view('admin.login'); // Tạo view này ở Bước 4
    }

    /**
     * Xử lý đăng nhập Admin
     */
    public function login(Request $request)
    {
        // 1. Kiểm tra dữ liệu đầu vào
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // 2. Thử đăng nhập bằng Guard 'admin'
        $credentials = $request->only('email', 'password');

        // GỌI GUARD 'admin'
        if (Auth::guard('admin')->attempt($credentials, $request->remember)) {
            // Nếu đăng nhập thành công
            return redirect()->intended(route('admin.dashboard')); 
            // Chuyển hướng đến trang dashboard admin (cần định nghĩa route này)
        }

        // 3. Nếu đăng nhập thất bại
        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Thông tin đăng nhập không hợp lệ.']);
    }

    /**
     * Xử lý đăng xuất Admin
     */
    public function logout(Request $request)
    {
        // Dùng Guard 'admin' để đăng xuất
        Auth::guard('admin')->logout();

        // Vô hiệu hóa session hiện tại (yêu cầu trong Laravel 10+)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Chuyển hướng về trang đăng nhập Admin
        return redirect()->route('admin.login');
    }
}