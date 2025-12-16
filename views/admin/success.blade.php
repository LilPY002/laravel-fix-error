@extends('layouts.admin')

@section('title', 'Thao Tác Thành Công')

@section('content')
<div class="product-detail-container" style="text-align: center;">
    
    <h1 style="color: #155724;">Thao Tác Thành Công!</h1>
    <p>Dữ liệu của bạn đã được xử lý thành công.</p>
    <hr style="margin: 20px 0;">

    <a href="/products" class="btn">
        Xem Danh Sách Sản Phẩm
    </a>
    
    <a href="/admin/products/create" class="btn" style="background-color: #5cb85c;">
        Thêm Sản Phẩm Khác
    </a>

</div>
@endsection