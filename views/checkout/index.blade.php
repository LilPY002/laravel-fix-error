@extends('layouts.store')

@section('title', 'Thông Tin Thanh Toán')

@section('content')
<div class="product-detail-container" style="display: block; max-width: 800px; margin: 40px auto;">
    <h1 style="text-align: center; margin-bottom: 30px;">Thông Tin Giao Hàng</h1>

    {{-- Hiển thị lỗi toàn cục hoặc lỗi giao dịch --}}
   @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

    {{-- LỖI XỬ LÝ FORM: Form sẽ gửi dữ liệu đến route checkout.place_order --}}
    <form action="{{ route('checkout.place_order') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="customer_name">Họ và Tên:</label>
            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}">
            @error('customer_name') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="customer_phone">Số Điện Thoại:</label>
            <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}">
            @error('customer_phone') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="shipping_address">Địa Chỉ Giao Hàng:</label>
            <textarea id="shipping_address" name="shipping_address" rows="3">{{ old('shipping_address') }}</textarea>
            @error('shipping_address') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>
        
        <div class="form-group">
            <label for="payment_method">Phương Thức Thanh Toán:</label>
            <select name="payment_method" id="payment_method" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                <option value="bank">Chuyển khoản Ngân hàng</option>
            </select>
            @error('payment_method') <p style="color: red; font-size: 0.9rem;">{{ $message }}</p> @enderror
        </div>

        <div style="text-align: right; margin-top: 30px;">
            <p style="font-size: 1.5rem; font-weight: bold; margin-bottom: 15px;">Tổng cộng: {{ number_format($total, 0, ',', '.') }} VNĐ</p>
            <button type="submit" class="btn" style="background-color: #ff5722; padding: 15px 30px; font-size: 1.1rem;">HOÀN TẤT ĐẶT HÀNG</button>
        </div>
    </form>
</div>
@endsection