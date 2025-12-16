@extends('layouts.store')

@section('title', $currentCategoryName ?? 'Sản Phẩm')

@section('content')

    {{-- Thông báo thành công --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tiêu đề trang --}}
    <div class="text-center mb-12">
        @if ($searchTerm)
            <h2 class="text-3xl font-bold mb-2">Kết quả tìm kiếm: "{{ $searchTerm }}"</h2>
            <p class="text-gray-500">Tìm thấy {{ $products->count() }} sản phẩm.</p>
        @else
            <h2 class="text-3xl font-bold mb-2 uppercase tracking-wide">{{ $currentCategoryName }}</h2>
            <p class="text-gray-500">Khám phá những thiết kế mới nhất của chúng tôi.</p>
        @endif
    </div>

    {{-- LƯỚI SẢN PHẨM --}}
    @if ($products->isEmpty())
        <div class="text-center py-20">
            <p class="text-xl text-gray-400">Chưa có sản phẩm nào trong danh mục này.</p>
            <a href="/" class="btn-primary mt-4 inline-block">Về Trang Chủ</a>
        </div>
    @else
        <div class="product-grid">
            @foreach ($products as $product)
                <div class="product-card" data-aos="fade-up" data-aos-delay="100">
                    
                    {{-- KHỐI ẢNH (Có wrapper để xử lý zoom) --}}
                    <div class="card-image-wrapper">
                        <a href="/product/{{ $product->id }}">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <img src="https://placehold.co/400x500/f5f5f5/333?text=No+Image" alt="No Image">
                            @endif
                        </a>
                        
                        {{-- Badge Mới (Ví dụ) --}}
                        @if($loop->index < 3) 
                            <span class="absolute top-3 left-3 bg-black text-white text-xs font-bold px-2 py-1 uppercase tracking-wider">New</span>
                        @endif
                    </div>

                    {{-- KHỐI NỘI DUNG --}}
                    <div class="card-content">
                        <h3>
                            <a href="/product/{{ $product->id }}" class="hover:underline">
                                {{ $product->name }}
                            </a>
                        </h3>
                        <p class="price">{{ number_format($product->price, 0, ',', '.') }} ₫</p>
                        
                        {{-- Nút hành động --}}
                        <div class="actions">
                            <a href="/product/{{ $product->id }}" class="btn">Xem Chi Tiết</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection