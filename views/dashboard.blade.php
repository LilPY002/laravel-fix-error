@extends('layouts.admin') {{-- Sử dụng Layout Admin có Sidebar --}}

@section('title', 'Tổng Quan Cửa Hàng')

@section('content')
<div class="product-detail-container" style="display: block; max-width: 100%;">
    
    <h1 style="margin-bottom: 30px; font-size: 2rem;">Tổng Quan Kinh Doanh</h1>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px;">
        
        <div style="background: #4e73df; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="font-size: 0.9rem; text-transform: uppercase; opacity: 0.8;">Tổng Doanh Thu</h3>
            <p style="font-size: 1.8rem; font-weight: bold; margin-top: 5px;">{{ number_format($totalRevenue, 0, ',', '.') }} VNĐ</p>
        </div>

        <div style="background: #1cc88a; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="font-size: 0.9rem; text-transform: uppercase; opacity: 0.8;">Tổng Đơn Hàng</h3>
            <p style="font-size: 1.8rem; font-weight: bold; margin-top: 5px;">{{ $totalOrders }}</p>
        </div>

        <div style="background: #36b9cc; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="font-size: 0.9rem; text-transform: uppercase; opacity: 0.8;">Sản Phẩm</h3>
            <p style="font-size: 1.8rem; font-weight: bold; margin-top: 5px;">{{ $totalProducts }}</p>
        </div>

        <div style="background: #f6c23e; color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="font-size: 0.9rem; text-transform: uppercase; opacity: 0.8;">Khách Hàng</h3>
            <p style="font-size: 1.8rem; font-weight: bold; margin-top: 5px;">{{ $totalCustomers }}</p>
        </div>
    </div>

    <h2 style="margin-bottom: 20px; font-size: 1.5rem;">Đơn Hàng Mới Nhất</h2>
    
    @if($recentOrders->isEmpty())
        <p>Chưa có đơn hàng nào.</p>
    @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã Đơn</th>
                    <th>Khách Hàng</th>
                    <th>Tổng Tiền</th>
                    <th>Trạng Thái</th>
                    <th>Ngày Đặt</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ number_format($order->total_amount, 0, ',', '.') }} đ</td>
                    <td>
                        <span class="status-{{ $order->status }}" style="padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; background-color: #eee;">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}" style="color: #4e73df; font-weight: bold; text-decoration: none;">Xem</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="text-align: right; margin-top: 15px;">
            <a href="{{ route('admin.orders.index') }}" style="color: #555; text-decoration: none;">Xem tất cả đơn hàng &rarr;</a>
        </div>
    @endif

</div>
@endsection