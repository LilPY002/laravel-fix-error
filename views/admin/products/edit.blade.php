@extends('layouts.admin')

@section('title', 'Sửa Sản Phẩm: ' . $product->name)

@section('content')
<div class="product-detail-container" style="max-width: 900px; margin: 0 auto; display: block;">
    <h1 class="admin-header-title" style="text-align: center; margin-bottom: 30px; color: #343a40;">Sửa Sản Phẩm</h1>

    <form action="/admin/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="category_id">Danh Mục:</label>
            <select id="category_id" name="category_id" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <option value="" disabled>--- Chọn Danh Mục ---</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="name">Tên Sản Phẩm:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group" style="background: #f9f9f9; padding: 15px; border-radius: 5px; border: 1px solid #eee;">
            <label for="image" style="font-weight: bold; font-size: 1.1rem;">Ảnh Đại Diện (Chính):</label>
            
            @if ($product->image)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Ảnh hiện tại" style="height: 150px; width: auto; border-radius: 4px; object-fit: cover; border: 1px solid #ddd;">
                    <p style="font-size: 0.85rem; color: #555; margin-top: 5px;">(Chọn file bên dưới nếu muốn thay đổi ảnh này)</p>
                </div>
            @endif
            
            <input type="file" id="image" name="image">
            @error('image') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group" style="background: #f9f9f9; padding: 15px; border-radius: 5px; border: 1px solid #eee; margin-top: 20px;">
            <label style="font-weight: bold; font-size: 1.1rem; display: block; margin-bottom: 15px;">Thư Viện Ảnh Bổ Sung:</label>

            @if($product->images->count() > 0)
                <p style="font-size: 0.9rem; margin-bottom: 10px;">Tích vào ô vuông để <strong>XÓA</strong> ảnh:</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 15px; margin-bottom: 20px;">
                    @foreach($product->images as $img)
                        <div style="position: relative; border: 1px solid #ddd; padding: 5px; background: #fff;">
                            <img src="{{ asset('storage/' . $img->image_path) }}" style="width: 100%; height: 100px; object-fit: cover;">
                            <div style="text-align: center; margin-top: 5px; background: #ffecec; padding: 5px;">
                                <label style="cursor: pointer; color: red; font-size: 0.85rem; font-weight: bold;">
                                    <input type="checkbox" name="delete_images[]" value="{{ $img->id }}"> Xóa
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: #777; font-style: italic; margin-bottom: 15px;">Sản phẩm này chưa có ảnh bổ sung nào.</p>
            @endif

            <label for="new_images" style="display: block; margin-top: 10px;">Thêm Ảnh Mới (Chọn nhiều):</label>
            <input type="file" id="new_images" name="new_images[]" multiple>
            <p style="font-size: 0.85rem; color: #555; margin-top: 5px;">Giữ phím Ctrl (hoặc Cmd) để chọn nhiều ảnh cùng lúc.</p>
            @error('new_images.*') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group mt-4">
            <label for="sizes">Kích Cỡ (Cách nhau dấu phẩy, vd: S,M,L):</label>
            <input type="text" id="sizes" name="sizes" value="{{ old('sizes', $product->sizes) }}">
            @error('sizes') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="price">Giá Tiền (VNĐ):</label>
            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" required>
            @error('price') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="description">Mô Tả:</label>
            <textarea id="description" name="description" rows="6">{{ old('description', $product->description) }}</textarea>
            @error('description') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>
        
        <div style="text-align: right; margin-top: 30px;">
            <a href="{{ route('products.index') }}" class="btn" style="background-color: #555; padding: 12px 25px;">Hủy</a>
            <button type="submit" class="btn" style="background-color: #007bff; padding: 12px 25px;">
                Lưu Thay Đổi
            </button>
        </div>
    </form>
</div>
@endsection