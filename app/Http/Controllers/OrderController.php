<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // 1. HIỂN THỊ DANH SÁCH TẤT CẢ ĐƠN HÀNG
    public function index()
    {
        // Lấy 10 đơn hàng mỗi trang, sắp xếp mới nhất lên đầu
        // Sử dụng paginate() để tương thích với link phân trang trong View
        $orders = Order::orderBy('created_at', 'desc')->paginate(10); 

        return view('admin.orders.index', compact('orders'));
    }

    // 2. HIỂN THỊ CHI TIẾT MỘT ĐƠN HÀNG
    public function show($id)
    {
        // Lấy đơn hàng theo ID, kèm theo quan hệ 'items' (chi tiết sản phẩm)
        // Lưu ý: Trong Model Order phải có function items()
        $order = Order::with('items')->findOrFail($id); 

        return view('admin.orders.show', compact('order'));
    }

    // 3. CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG
    public function updateStatus(Request $request, $id)
    {
        // Kiểm tra dữ liệu đầu vào
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        // Tìm và cập nhật
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        // Chuyển hướng về trang chi tiết kèm thông báo
        return redirect()->route('admin.orders.show', $order->id)
                         ->with('success', 'Trạng thái đơn hàng đã được cập nhật!');
    }
}