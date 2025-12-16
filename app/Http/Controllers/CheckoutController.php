<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Order; 
use App\Models\OrderItem; 
use App\Models\User;     
use App\Models\Product;  
use Illuminate\Http\RedirectResponse; 

class CheckoutController extends Controller
{
    // 1. HIỂN THỊ FORM THANH TOÁN
    public function index()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        // Tính toán tổng tiền
        $total = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        return view('checkout.index', compact('cart', 'total'));
    }

    // 2. XỬ LÝ VÀ LƯU ĐƠN HÀNG
    public function placeOrder(Request $request): RedirectResponse
    {
        // 1. Kiểm tra giỏ hàng
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Không có sản phẩm nào trong giỏ hàng.');
        }

        // 2. Kiểm tra dữ liệu Form
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:15',
            'shipping_address' => 'required|string|max:255',
            'payment_method' => 'required|in:cod,bank'
        ]);

        // 3. Tính toán tổng tiền cuối cùng
        $total_amount = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        DB::beginTransaction();

        try {
            // 4. LƯU THÔNG TIN VÀO BẢNG ORDERS
            $order = Order::create([
                'user_id' => Auth::check() ? Auth::id() : null, 
                'customer_name' => $request->customer_name,
                'customer_email' => Auth::check() ? Auth::user()->email : $request->customer_email, 
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'total_amount' => $total_amount,
                'status' => 'pending',
            ]);

            // 5. LƯU THÔNG TIN VÀO BẢNG ORDER_ITEMS
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'size' => $item['size'] ?? null, // <-- THÊM DÒNG NÀY
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
            ]);
            }
            
            // 6. XÓA GIỎ HÀNG SAU KHI ĐẶT HÀNG THÀNH CÔNG
            Session::forget('cart');

            DB::commit();

            return redirect()->route('checkout.success')->with('order_id', $order->id);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Đã xảy ra lỗi khi đặt hàng. Vui lòng thử lại.');
        }
    }
    /**
 * Hiển thị trang báo đặt hàng thành công
 */
public function success(Request $request)
{
    // Nếu không có order_id trong session (ví dụ: người dùng truy cập trực tiếp), 
    // chuyển hướng về trang chủ
    if (!session()->has('order_id')) {
        return redirect('/');
    }
    
    // Hiển thị trang thành công
    return view('checkout.success');
}   
}