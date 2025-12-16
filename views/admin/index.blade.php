@extends('layouts.admin')

@section('title', 'Tất Cả Sản phẩm')

@section('content')

    <section class="all-products">
        <h2>Tất Cả Sản Phẩm</h2>
        <p>Khám phá toàn bộ mặt hàng của chúng tôi.</p>

        <div class="product-grid">

            @foreach ($products as $product)
                <div class="product-card">

                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <img src="https://placehold.co/300x300/e0e0e0/333?text=No+Image" alt="No Image">
                    @endif
                    <h3>{{ $product->name }}</h3>
                    <p class="price">{{ number_format($product->price, 0, ',', '.') }} VNĐ</p>
                    
                    <a href="/product/{{ $product->id }}" class="btn">Xem chi tiết</a>
                    <a href="/admin/products/{{ $product->id }}/edit" class="btn" style="background-color: #f0ad4e;">Sửa</a>
                    
                    <form action="/admin/products/{{ $product->id }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background-color: #d9534f;" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                            Xóa
                        </button>
                    </form>

                </div>
            @endforeach
            </div> </section>

@endsection