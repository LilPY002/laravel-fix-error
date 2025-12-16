@extends('layouts.admin')

@section('title', 'Thêm Sản Phẩm Mới')

@section('content')
<div class="product-detail-container"> <h1>Thêm Sản Phẩm Mới</h1>

   <form action="/admin/products" method="POST" enctype="multipart/form-data">
    @csrf

        <div class="form-group">
            <label for="name">Tên Sản Phẩm:</label>
            <input type="text" id="name" name="name">
        </div>  

        <div class="form-group">
        <label for="image">Hình Ảnh Sản Phẩm:</label>
        <input type="file" id="image" name="image">
    </div>

        <div class="form-group">
            <label for="price">Giá Tiền (VNĐ):</label>
            <input type="number" id="price" name="price">
        </div>

        <div class="form-group">
            <label for="description">Mô Tả:</label>
            <textarea id="description" name="description" rows="5"></textarea>
        </div>

        <button type="submit" class="btn">Lưu Sản Phẩm</button>
    </form>
</div>

<style>
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-sizing: border-box; /* Quan trọng */
    }
</style>
@endsections