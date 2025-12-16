@extends('layouts.admin')

@section('title', 'Sửa Danh Mục: ' . $category->name)

@section('content')
<div class="product-detail-container" style="max-width: 600px; margin: 0 auto;">
    <h1 class="admin-header-title" style="text-align: center; margin-bottom: 30px; color: #343a40;">Sửa Danh Mục</h1>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT') <div class="form-group">
            <label for="name">Tên Danh Mục:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
            @error('name')
                <p style="color: red; font-size: 0.9rem;">{{ $message }}</p>
            @enderror
        </div>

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
    @error('category_id')
        <p style="color: red; font-size: 0.9rem;">{{ $message }}</p>
    @enderror
</div>
        
        <div style="text-align: right; margin-top: 30px;">
            <a href="{{ route('categories.index') }}" class="btn" style="background-color: #555; padding: 12px 25px;">Hủy</a>
            <button type="submit" class="btn" style="background-color: #007bff; padding: 12px 25px;">
                Cập Nhật Danh Mục
            </button>
        </div>
    </form>
</div>
@endsection 