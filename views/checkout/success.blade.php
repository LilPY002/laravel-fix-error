@extends('layouts.store')

@section('title', 'Đặt Hàng Thành Công')

@section('content')

<div class="success-page-wrapper">
    <div class="success-card">
        
        <div class="success-icon-box">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
        </div>

        <h1>Cảm Ơn Bạn!</h1>
        <p style="font-weight: 500; color: #555;">Đơn hàng của bạn đã được tiếp nhận.</p>

        <div class="order-number">
            Mã đơn: #{{ session('order_id') }}
        </div>

        <p class="success-desc">
            Chúng tôi sẽ liên hệ với bạn để xác nhận đơn hàng trong thời gian sớm nhất. 
            Kiểm tra email để xem chi tiết.
        </p>

        <div style="display: flex; justify-content: center; gap: 15px;">
            <a href="{{ url('/') }}" class="btn" style="background-color: #fff; color: #000; border: 1px solid #ddd;">
                Về Trang Chủ
            </a>
            <a href="{{ url('/products') }}" class="btn">
                Tiếp Tục Mua
            </a>
        </div>

    </div>
</div>

@endsection