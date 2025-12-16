<?php

namespace App\Http\Controllers;

use App\Models\Product; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Storage; // Xử lý file ảnh
use App\Models\Category;
use App\Models\ProductImage;
class ProductController extends Controller
{
    // Hàm hiển thị danh sách sản phẩm (Dành cho Admin)
    public function index()
    {
        $products = Product::all();
        return view('admin.index', ['products' => $products]);
    }
    
    // Hiển thị form Thêm Mới
   public function create()
{
    // Lấy tất cả danh mục để hiển thị trong dropdown
    $categories = Category::all(); 
    return view('admin.products.create', compact('categories'));
}

    // LƯU (STORE) sản phẩm mới
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'image' => 'required|image|max:2048', // Ảnh đại diện (Bắt buộc)
        'images.*' => 'image|max:2048',       // Ảnh bổ sung (Từng ảnh một)
        // ... các validate khác ...
    ]);

    // 1. Xử lý Ảnh Đại Diện (Giống cũ)
    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
    }

    // 2. Tạo Sản Phẩm
    $product = Product::create([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'category_id' => $request->category_id,
        'sizes' => $request->sizes,
        'image' => $imagePath, // Lưu ảnh đại diện
    ]);

    // 3. Xử lý Ảnh Bổ Sung (Nếu có)
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $path = $file->store('products', 'public');
            // Lưu vào bảng product_images
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
            ]);
        }
    }

    return redirect()->route('admin.products.index')
                     ->with('success', 'Thêm sản phẩm thành công!');
}
    // Hiển thị form Sửa
    public function edit($id)
{
    $product = Product::findOrFail($id);
    // Lấy tất cả danh mục để hiển thị trong dropdown
    $categories = Category::all(); 
    return view('admin.products.edit', compact('product', 'categories'));
}

    // CẬP NHẬT (UPDATE) sản phẩm
    // TRONG FILE ProductController.php
 public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    // ... Validate (giống store, nhưng image đại diện là 'nullable') ...

    // 1. Xử lý Ảnh Đại Diện Mới (Nếu có upload)
    if ($request->hasFile('image')) {
        // Xóa ảnh cũ nếu có
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->image = $request->file('image')->store('products', 'public');
    }

    // Cập nhật thông tin cơ bản
    $product->update([
        'name' => $request->name,
        // ... các trường khác ...
        'sizes' => $request->sizes,
        // 'image' đã được cập nhật ở trên nếu có
    ]);

    // 2. Xử lý XÓA ảnh bổ sung (Nếu có chọn checkbox)
    if ($request->has('delete_images')) {
        foreach ($request->delete_images as $imageId) {
            $image = ProductImage::find($imageId);
            if ($image) {
                // Xóa file khỏi storage
                Storage::disk('public')->delete($image->image_path);
                // Xóa dòng khỏi database
                $image->delete();
            }
        }
    }

    // 3. Xử lý THÊM ảnh bổ sung mới (Nếu có upload)
    if ($request->hasFile('new_images')) {
        foreach ($request->file('new_images') as $file) {
            $path = $file->store('products', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
            ]);
        }
    }

    return redirect()->route('admin.products.index')
                     ->with('success', 'Cập nhật sản phẩm thành công!');
}

    // XÓA (DELETE) sản phẩm
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // 1. Xóa file ảnh khỏi storage (Quan trọng!)
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // 2. Xóa dữ liệu database
        $product->delete();

        return redirect('/admin/success');
    }

    // Hiển thị trang báo thành công
    public function showSuccess()
    {
        return view('admin.success');
    }
}