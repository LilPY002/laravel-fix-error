@extends('layouts.store')

@section('title', 'Giỏ Hàng')

@section('content')
<div class="max-w-5xl mx-auto py-10">
    
    <h1 class="text-3xl font-bold mb-8 text-center uppercase tracking-widest">Giỏ Hàng Của Bạn</h1>

    @if (session('success'))
        <div class="alert alert-success mb-6">{{ session('success') }}</div>
    @endif
    
    @php $total = 0; @endphp

    @if($cart && count($cart) > 0)
        <div class="overflow-x-auto">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th class="text-left pl-4">Sản phẩm</th>
                        <th class="text-center">Giá</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-right pr-4">Tổng</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $details)
                        @php 
                            $subtotal = $details['price'] * $details['quantity'];
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-4">
                                    @if ($details['image'])
                                        <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}" class="cart-product-img">
                                    @else
                                        <img src="https://placehold.co/80x100/e0e0e0/333?text=No+Img" class="cart-product-img">
                                    @endif
                                    
                                    <div>
                                        <div class="cart-product-name">{{ $details['name'] }}</div>
                                        @if(isset($details['size']) && $details['size'])
                                            <div class="text-xs text-gray-500 mt-1">Size: {{ $details['size'] }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="text-center font-medium">{{ number_format($details['price'], 0, ',', '.') }} ₫</td>

                            <td class="text-center">
                                <form method="POST" action="{{ route('cart.update', $id) }}" class="flex items-center justify-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="cart-quantity-input">
                                    <button type="submit" class="text-xs underline hover:text-blue-600">Lưu</button>
                                </form>
                            </td>

                            <td class="text-right font-bold pr-4">{{ number_format($subtotal, 0, ',', '.') }} ₫</td>

                            <td class="text-center">
                                <form method="POST" action="{{ route('cart.remove', $id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-600 transition" onclick="return confirm('Xóa sản phẩm này?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>                                      
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="cart-total-box">
            <div class="flex justify-between items-center mb-6 border-b pb-4">
                <span class="text-lg font-medium text-gray-600">Tạm tính</span>
                <span class="text-xl font-bold">{{ number_format($total, 0, ',', '.') }} ₫</span>
            </div>
            <div class="flex justify-end gap-4">
                <a href="{{ url('/products') }}" class="btn bg-white text-black border border-black hover:bg-gray-100">
                    Tiếp tục mua
                </a>
                <a href="{{ route('checkout.index') }}" class="btn bg-black text-white hover:opacity-80">
                    Thanh toán ngay
                </a>
            </div>
        </div>

    @else
        <div class="text-center py-20">
            <p class="text-xl text-gray-400 mb-6">Giỏ hàng của bạn đang trống.</p>
            <a href="{{ url('/products') }}" class="btn bg-black text-white">Khám phá ngay</a>
        </div>
    @endif

</div>
@endsection