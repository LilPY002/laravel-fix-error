<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Str; 
use App\Models\Category; 

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    // Lấy tất cả danh mục, sắp xếp theo tên
    $categories = Category::orderBy('name')->get(); 

    // Trả về view admin.categories.index
    return view('admin.categories.index', compact('categories'));
}
//
    public function create()
{
    return view('admin.categories.create'); // Trả về form thêm mới
}

    /// TRONG FILE CategoryController.php
// ...
public function store(Request $request)
{
    // 1. Kiểm tra dữ liệu (Validation)
    $request->validate([
        'name' => 'required|max:255',
        // Kiểm tra slug: phải là duy nhất trong bảng 'categories'
        'slug' => 'required|max:255|unique:categories,slug', 
    ]);

    // 2. Lưu dữ liệu vào database
    Category::create([
        'name' => $request->name,
        'slug' => $request->slug,
    ]);

    // 3. Chuyển hướng về trang danh sách với thông báo thành công
    return redirect()->route('categories.index')->with('success', 'Danh mục "' . $request->name . '" đã được tạo thành công!');
}
// ...

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id)
{
    $category = Category::findOrFail($id); // Tìm danh mục để gửi ra form
    return view('admin.categories.edit', compact('category'));
}

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, $id)
{
    // 1. Validation (Kiểm tra dữ liệu)
    $request->validate([
        'name' => 'required|max:255',
        // Kiểm tra slug phải duy nhất, bỏ qua slug hiện tại của chính nó
        'slug' => 'nullable|max:255|unique:categories,slug,'.$id, 
    ]);

    $category = Category::findOrFail($id);
    
    // 2. Tự động tạo slug nếu trống (giống như hàm store)
    $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
    
    // 3. Cập nhật dữ liệu
    $category->update([
        'name' => $request->name,
        'slug' => $slug,
    ]);

    // 4. Chuyển hướng về trang danh sách
    return redirect()->route('categories.index')->with('success', 'Danh mục "' . $category->name . '" đã được cập nhật thành công!');
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{
    $category = Category::findOrFail($id);
    $categoryName = $category->name;
    
    // Xóa danh mục
    $category->delete();

    // Chuyển hướng về trang danh sách
    return redirect()->route('categories.index')->with('success', 'Danh mục "' . $categoryName . '" đã được xóa thành công!');
}
}
