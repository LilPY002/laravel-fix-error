@extends('layouts.store')

@section('title', $product->name)

@section('content')

<div class="product-detail-container flex flex-col md:flex-row gap-10 mb-20" data-aos="fade-up">
    
    <div class="product-gallery w-full md:w-1/2">
        
        <div class="main-image-container mb-4 overflow-hidden rounded-lg bg-gray-100 relative group" style="aspect-ratio: 3/4;">
            @if ($product->image)
                <img id="mainImage" 
                     src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110 cursor-zoom-in">
            @else
                <img id="mainImage" src="https://placehold.co/600x800/e0e0e0/333?text=No+Image" class="w-full h-full object-cover">
            @endif
        </div>

        @if($product->images->count() > 0)
            <div class="thumbnails-container flex gap-3 overflow-x-auto pb-2">
                
                @if ($product->image)
                    <div class="thumb-item cursor-pointer border-2 border-black rounded overflow-hidden flex-shrink-0 w-20 h-24" 
                         onclick="changeImage(this, '{{ asset('storage/' . $product->image) }}')">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                    </div>
                @endif

                @foreach($product->images as $img)
                    <div class="thumb-item cursor-pointer border-2 border-transparent rounded overflow-hidden flex-shrink-0 w-20 h-24 hover:border-gray-400 transition" 
                         onclick="changeImage(this, '{{ asset('storage/' . $img->image_path) }}')">
                        <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                    </div>
                @endforeach

            </div>
        @endif
        
    </div>

    <div class="product-info w-full md:w-1/2">
        <h1 class="text-4xl font-extrabold mb-4 uppercase tracking-wide text-gray-900">{{ $product->name }}</h1>
        
        <p class="price text-2xl font-bold text-black mb-6">
            {{ number_format($product->price, 0, ',', '.') }} ₫
        </p>
        
        <div class="description mb-8 text-gray-600 leading-relaxed text-sm">
            <strong class="text-black uppercase tracking-wider block mb-2">Mô tả sản phẩm:</strong>
            {!! nl2br(e($product->description)) !!}
        </div>
        
        <form method="POST" action="{{ route('cart.add', $product->id) }}">
            @csrf
            
            @if($product->sizes)
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-3">
                        <label class="font-bold text-gray-900 uppercase tracking-wide text-sm">Chọn Size</label>
                        <a href="#" class="text-xs text-gray-500 underline hover:text-black">Hướng dẫn chọn size</a>
                    </div>
                    
                    <div class="flex flex-wrap gap-3">
                        @foreach(explode(',', $product->sizes) as $size)
                            @php $size = trim($size); @endphp
                            @if($size !== "")
                                <label class="cursor-pointer relative group">
                                    <input type="radio" name="size" value="{{ $size }}" class="peer sr-only" required>
                                    
                                    <div class="w-12 h-12 flex items-center justify-center border border-gray-300 bg-white text-gray-900 text-sm font-semibold transition-all 
                                                peer-checked:border-black peer-checked:bg-black peer-checked:text-white 
                                                group-hover:border-black">
                                        {{ $size }}
                                    </div>
                                </label>
                            @endif
                        @endforeach
                    </div>
                    @error('size') 
                        <p class="text-red-500 text-xs mt-2 font-medium flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                            Vui lòng chọn size
                        </p> 
                    @enderror
                </div>
            @endif

            {{-- Thông báo thành công --}}
            @if (session('success'))
                <div class="alert alert-success mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex gap-4 flex-col sm:flex-row">
                <button type="submit" class="btn w-full py-4 text-center bg-black text-white font-bold uppercase tracking-widest hover:bg-gray-800 transition">
                    Thêm vào giỏ
                </button>
                
                <a href="{{ route('cart.index') }}" class="btn w-full py-4 text-center bg-white text-black border border-black font-bold uppercase tracking-widest hover:bg-gray-100 transition">
                    Xem Giỏ hàng
                </a>
            </div>
        </form>
    </div>
</div>

<hr class="my-16 border-gray-200">

@if(isset($relatedProducts) && $relatedProducts->count() > 0)
<div class="mt-10" data-aos="fade-up">
    <h2 class="text-2xl font-bold uppercase tracking-widest text-center mb-10">Có thể bạn sẽ thích</h2>
    
    <div class="product-grid">
        @foreach ($relatedProducts as $related)
            <div class="product-card">
                <div class="card-image-wrapper">
                    <a href="/product/{{ $related->id }}">
                        @if ($related->image)
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}">
                        @else
                            <img src="https://placehold.co/400x500/f5f5f5/333?text=No+Image" alt="No Image">
                        @endif
                    </a>
                </div>
                <div class="card-content">
                    <h3><a href="/product/{{ $related->id }}">{{ $related->name }}</a></h3>
                    <p class="price">{{ number_format($related->price, 0, ',', '.') }} ₫</p>
                    <div class="actions">
                        <a href="/product/{{ $related->id }}" class="btn">Xem Chi Tiết</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<script>
    function changeImage(element, newSrc) {
        // 1. Đổi ảnh lớn
        document.getElementById('mainImage').src = newSrc;

        // 2. Xử lý viền active
        document.querySelectorAll('.thumb-item').forEach(item => {
            item.classList.remove('border-black');
            item.classList.add('border-transparent');
        });
        element.classList.remove('border-transparent', 'hover:border-gray-400');
        element.classList.add('border-black');
    }
</script>

@endsection