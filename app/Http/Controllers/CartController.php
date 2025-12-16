<?php

namespace App\Http\Controllers;

use App\Models\Product; // Cần dùng Model Product
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session; // Cần dùng Session

class CartController extends Controller
{
    // Hàm này sẽ hiển thị trang giỏ hàng
    public function index()
    {
        // Lấy dữ liệu giỏ hàng từ Session
        $cart = Session::get('cart', []); 
        
        // Trả về view và gửi dữ liệu giỏ hàng sang view
        return view('cart.index', compact('cart'));
    }

    // Hàm này sẽ xử lý logic thêm sản phẩm vào Session
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = Session::get('cart', []);
        
        // Lấy size khách chọn (nếu sản phẩm có size)
        $size = $request->input('size');

        // Nếu sản phẩm có thiết lập size mà khách chưa chọn -> Báo lỗi
        if ($product->sizes && !$size) {
            return redirect()->back()->withErrors(['size' => 'Vui lòng chọn size!']);
        }

        // TẠO ID ĐỘC NHẤT CHO GIỎ HÀNG: ID sản phẩm + Size
        // Ví dụ: sản phẩm ID 1, size M -> Cart ID là "1_M"
        $cartID = $product->id . ($size ? '_' . $size : '');

        if (isset($cart[$cartID])) {
            $cart[$cartID]['quantity']++;
        } else {
            $cart[$cartID] = [
                "product_id" => $product->id,
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image,
                "size" => $size // Lưu size vào session
            ];
        }

        Session::put('cart', $cart);
        return redirect()->back()->with('success', 'Đã thêm vào giỏ hàng!');
    }
    public function update(Request $request, $id)
    {
        // 1. Kiểm tra số lượng nhập vào (phải là số, tối thiểu là 1)
        $request->validate([
            'quantity' => 'required|numeric|min:1'
        ]);

        // 2. Lấy giỏ hàng hiện tại
        $cart = Session::get('cart');

        // 3. Cập nhật số lượng
        if(isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
        }

        // 4. Chuyển hướng người dùng về trang giỏ hàng với thông báo
        return redirect()->back()->with('success', 'Số lượng đã được cập nhật!');
    }
}