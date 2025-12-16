@extends('layouts.store')

@section('title', 'Trang chủ - Cửa hàng ABC')

@section('content')

    {{-- HERO BANNER --}}
    <section class="banner" data-aos="zoom-in" data-aos-duration="1000">
        <h2>Bộ Sưu Tập Mùa Hè</h2>
        <p class="text-lg mb-6">Phong cách tối giản, tinh tế và hiện đại.</p>
        <a href="/products" class="btn-primary">
            Mua Ngay
        </a>
    </section>

    {{-- KHỐI DANH MỤC (BENTO GRID STYLE) --}}
    <section class="mb-20" data-aos="fade-up">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 h-[500px]">
            
            <div class="relative md:col-span-2 group overflow-hidden cursor-pointer h-full">
                <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover transition duration-700 group-hover:scale-105" alt="Women">
                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition"></div>
                <div class="absolute bottom-8 left-8 text-white">
                    <h3 class="text-3xl font-bold uppercase mb-2">Thời Trang Nữ</h3>
                    <a href="/products" class="text-sm font-bold underline underline-offset-4 hover:text-gray-200">Xem Ngay &rarr;</a>
                </div>
            </div>

            <div class="flex flex-col gap-4 h-full">
                
                <div class="relative flex-1 group overflow-hidden cursor-pointer">
                    {{-- CHÚ Ý: Đảm bảo bạn đã có file public/images/men.jpg --}}
                    <img src="{{ asset('images/men.jpg') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105" alt="Men">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <h3 class="text-xl font-bold uppercase">Đồ Nam</h3>
                    </div>
                </div>

                <div class="relative flex-1 group overflow-hidden cursor-pointer">
                    {{-- CHÚ Ý: Đảm bảo bạn đã có file public/images/accessories.jpg --}}
                    <img src="{{ asset('images/accessories.jpg') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105" alt="Accessories">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <h3 class="text-xl font-bold uppercase">Phụ Kiện</h3>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    {{-- SẢN PHẨM NỔI BẬT --}}
    <section class="featured-products">
        <div class="text-center mb-10" data-aos="fade-up">
            <h2 class="text-2xl font-bold uppercase tracking-widest">Sản phẩm Nổi bật</h2>
            <div class="w-16 h-1 bg-black mx-auto mt-2"></div>
        </div>

        <div class="product-grid">
            
            {{-- Vòng lặp sản phẩm --}}
            @foreach ($featuredProducts as $index => $product)
                <div class="product-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">

                    {{-- KHỐI ẢNH --}}
                    <div class="card-image-wrapper">
                        <a href="/product/{{ $product->id }}">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <img src="https://placehold.co/400x533/f5f5f5/333?text=No+Image" alt="No Image">
                            @endif
                        </a>
                    </div>

                    {{-- KHỐI NỘI DUNG --}}
                    <div class="card-content">
                        <h3>
                            <a href="/product/{{ $product->id }}" class="hover:underline">
                                {{ $product->name }}
                            </a>
                        </h3>
                        <p class="price">{{ number_format($product->price, 0, ',', '.') }} ₫</p>
                        
                        <div class="actions">
                            <a href="/product/{{ $product->id }}" class="btn">Xem Chi Tiết</a>
                        </div>
                    </div>
                    
                </div>
            @endforeach

        </div>
        
        <div class="text-center mt-12" data-aos="fade-up">
            <a href="/products" class="btn-primary" style="background-color: #000; color: #fff; border-color: #000;">Xem Tất Cả Sản Phẩm</a>
        </div>
    </section>

@endsection