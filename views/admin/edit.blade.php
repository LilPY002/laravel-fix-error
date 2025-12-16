@extends('layouts.admin')

@section('title', 'Sửa Sản Phẩm')

@section('content')
<div class="product-detail-container">
    <h1>Sửa Sản Phẩm: {{ $product->name }}</h1>

    <form action="/admin/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') 

        <div class="form-group">
            <label for="name">Tên Sản Phẩm:</label>
            <input type="text" id="name" name="name" value="{{ $product->name }}">
        </div>
        
        <div class="form-group">
        <label for="image">Hình Ảnh Sản Phẩm:</label>
        <input type="file" id="image" name="image">
    </div>

        <div class="form-group">
            <label for="price">Giá Tiền (VNĐ):</label>
            <input type="number" id="price" name="price" value="{{ $product->price }}">
        </div>

        <div class="form-group">
            <label for="description">Mô Tả:</label>
            <textarea id="description" name="description" rows="5">{{ $product->description }}</textarea>
        </div>

        <button type="submit" class="btn">Cập Nhật Sản Phẩm</button>
    </form>
</div>

@endsection