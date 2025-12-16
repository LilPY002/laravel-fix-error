@extends('layouts.admin')

@section('title', 'Quản Lý Đơn Hàng')

@section('content')
<div class="product-detail-container" style="display: block;">
    <div class="admin-header">
        <h1>Danh Sách Đơn Hàng</h1>
        <p>Tổng cộng: {{ $orders->count() }} đơn hàng</p>
    </div>

    @if ($orders->isEmpty())
        <div class="success-message" style="text-align: center;">
            <p style="color: #555;">Chưa có đơn hàng nào được đặt.</p>
        </div>
    @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã Đơn</th>
                    <th>Khách Hàng</th>
                    <th>Tổng Tiền</th>
                    <th>Địa Chỉ</th>
                    <th>Trạng Thái</th>
                    <th>Ngày Đặt</th>
                    <th style="width: 150px; text-align: center;">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                <tr>
                    <td data-label="Mã Đơn">#{{ $order->id }}</td>
                    {{-- Các cột này phải đảm bảo tồn tại trong bảng 'orders' --}}
                    <td data-label="Khách Hàng">{{ $order->customer_name }}</td>
                    <td data-label="Tổng Tiền">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</td>
                    <td data-label="Địa Chỉ">{{ $order->shipping_address }}</td>
                    
                    <td data-label="Trạng Thái">
                        {{-- Hiển thị trạng thái với màu sắc tương ứng --}}
                        <span style="padding: 5px 10px; border-radius: 4px; font-weight: bold; background-color: {{ $order->status == 'pending' ? '#ffc107' : ($order->status == 'completed' ? '#28a745' : '#dc3545') }}; color: {{ $order->status == 'pending' ? '#333' : '#fff' }};">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    
                    <td data-label="Ngày Đặt">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    
                    {{-- SỬA LỖI CÚ PHÁP: Chỉ giữ lại một thẻ <td> duy nhất --}}
                    <td data-label="Hành Động" class="actions-col" style="text-align: center;">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn" style="background-color: #007bff; padding: 8px 12px; font-size: 0.85rem;">
                            Chi tiết
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection