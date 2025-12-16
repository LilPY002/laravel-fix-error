@extends('layouts.admin')

@section('title', 'Thêm Sản Phẩm Mới')

@section('content')
<div class="product-detail-container" style="max-width: 800px; margin: 0 auto; display: block;">
    <h1 class="admin-header-title" style="text-align: center; margin-bottom: 30px;">Thêm Sản Phẩm Mới</h1>

    <form action="/admin/products" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="category_id">Danh Mục:</label>
            <select id="category_id" name="category_id" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <option value="" disabled selected>--- Chọn Danh Mục ---</option>
                
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
                
            </select>
            @error('category_id')
                <p style="color: red; font-size: 0.9rem;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="name">Tên Sản Phẩm:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p style="color: red; font-size: 0.9rem;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
    <label for="image">Ảnh Đại Diện (Bắt buộc):</label>
    <input type="file" id="image" name="image" class="form-control-file" required>
    @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
</div>

<div class="form-group mt-4">
    <label for="images">Ảnh Bổ Sung (Chọn nhiều - Tùy chọn):</label>
    <input type="file" id="images" name="images[]" class="form-control-file" multiple>
    <small class="text-gray-500">Nhấn giữ Ctrl (hoặc Cmd) để chọn nhiều ảnh.</small>
    @error('images.*') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
</div>

        <div class="form-group">
            <label for="price">Giá Tiền (VNĐ):</label>
            <input type="number" id="price" name="price" value="{{ old('price') }}" required>
            @error('price')
                <p style="color: red; font-size: 0.9rem;">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
    <label for="sizes">Kích Cỡ (Nhập cách nhau bằng dấu phẩy, vd: S,M,L,XL):</label>
    <input type="text" id="sizes" name="sizes" value="{{ old('sizes') }}" placeholder="S,M,L,XL">
    @error('sizes') <p style="color: red;">{{ $message }}</p> @enderror
</div>

        <div class="form-group">
            <label for="description">Mô Tả:</label>
            <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
            @error('description')
                <p style="color: red; font-size: 0.9rem;">{{ $message }}</p>
            @enderror
        </div>
        
        <div style="text-align: right; margin-top: 30px;">
            <a href="{{ route('products.index') }}" class="btn" style="background-color: #555; padding: 12px 25px;">Hủy</a>
            <button type="submit" class="btn" style="background-color: #28a745; padding: 12px 25px;">
                Lưu Sản Phẩm
            </button>
        </div>
    </form>
</div>
@endsection