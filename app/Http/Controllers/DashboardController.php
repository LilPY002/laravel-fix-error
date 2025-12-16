<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Thống kê số liệu
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCustomers = User::where('is_admin', 0)->count(); // Chỉ đếm khách, không đếm admin
        
        // Tính tổng doanh thu (chỉ tính các đơn đã hoàn thành hoặc tất cả tùy bạn)
        // Ở đây ta tính tổng tất cả đơn hàng
        $totalRevenue = Order::sum('total_amount');

        // 2. Lấy 5 đơn hàng mới nhất để hiển thị nhanh
        $recentOrders = Order::orderBy('created_at', 'desc')->take(5)->get();

        // 3. Trả về view dashboard kèm dữ liệu
        return view('dashboard', compact('totalProducts', 'totalOrders', 'totalCustomers', 'totalRevenue', 'recentOrders'));
    }
}