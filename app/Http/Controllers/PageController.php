<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product; 

class PageController extends Controller
{
    // Hiển thị Trang chủ
    public function home()
    {
        $featuredProducts = Product::take(2)->get();
        return view('home', [
            'featuredProducts' => $featuredProducts
        ]);
    }

    // Hiển thị Trang Sản phẩm
  public function products(Request $request) // <-- ĐẢM BẢO NHẬN VÀO $request
{
    $query = Product::query();
    
    // 1. Logic Lọc theo Danh mục (Category)
    if ($request->has('category')) {
        $slug = $request->category;
        $category = Category::where('slug', $slug)->first();

        if ($category) {
            $query->where('category_id', $category->id);
        }
    }

    // 2. Logic Lọc theo TỪ KHÓA TÌM KIẾM
    if ($request->has('search') && $request->search != '') {
        $searchTerm = $request->search;
        $query->where('name', 'like', '%' . $searchTerm . '%') // Tìm theo Tên
              ->orWhere('description', 'like', '%' . $searchTerm . '%'); // Hoặc theo Mô tả
    }

    // 3. Lấy sản phẩm đã được lọc
    $products = $query->get();

    // 4. Trả về view, gửi kèm từ khóa tìm kiếm (để hiển thị trên giao diện)
    return view('products', [
        'products' => $products,
        'searchTerm' => $searchTerm ?? null, // Gửi từ khóa tìm kiếm
        'currentCategoryName' => isset($category) ? $category->name : 'Tất Cả Sản Phẩm'
    ]);
}

    // Hiển thị Trang Chi tiết Sản phẩm
   public function show($id)
    {
        $product = Product::findOrFail($id);
        
        // Lấy 4 sản phẩm khác (ngẫu nhiên) để làm "Sản phẩm liên quan"
        // where('id', '!=', $id): Không lấy chính nó
        $relatedProducts = Product::where('id', '!=', $id)->inRandomOrder()->take(4)->get();

        return view('product-detail', [
            'product' => $product,
            'relatedProducts' => $relatedProducts // Gửi thêm biến này
        ]);
    }

    // Hiển thị Trang Liên hệ
    public function contact()
    {
        return view('contact');
    }
}