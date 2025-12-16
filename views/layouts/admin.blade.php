
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Admin Dashboard')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- CSS TÙY CHỈNH CHO ADMIN -->
        <style>
            .admin-container {
                display: flex;
                min-height: 100vh;
            }
            .admin-sidebar {
                width: 250px;
                background-color: #e9e9e9; /* NỀN XÁM NHẠT để phân chia */
                color: #333; /* Chữ đen */
                padding: 20px;
                box-shadow: 2px 0 5px rgba(0,0,0,0.1);
                position: fixed;
                height: 100%;
                border-right: 1px solid #ddd; /* Đường viền mỏng */
            }
            .admin-content {
                margin-left: 250px; /* Bằng chiều rộng sidebar */
                flex-grow: 1;
                padding: 30px;
                background-color: #fff; /* NỀN CHÍNH TRẮNG TINH */
            }
            .sidebar-link {
                display: block;
                padding: 10px 15px;
                margin-bottom: 5px;
                color: #333;
                text-decoration: none;
                border-radius: 4px;
                transition: background-color 0.2s;
                font-weight: 500;
            }
            .sidebar-link:hover {
                background-color: #dcdcdc; /* Nền hover sáng */
                color: #000;
            }
        </style>
    </head>
    <body>
        <div class="admin-container">
            
            <!-- SIDEBAR (MENU) -->
            <div class="admin-sidebar">
                <h1 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 30px; color: #000;">
                    QUẢN TRỊ CỬA HÀNG
                </h1>

                <a href="{{ route('admin.orders.index') }}" class="sidebar-link">
                    Đơn Hàng
                </a>
                <a href="/admin/products" class="sidebar-link">
                    Sản Phẩm (CRUD)
                </a>
                <a href="/admin/categories" class="sidebar-link">
                    Quản Lý Danh Mục
                </a>
                <a href="/admin/products/create" class="sidebar-link">
                    Thêm Sản Phẩm Mới
                </a>
                <hr style="margin: 20px 0; border-color: #ccc;">
                <a href="/" class="sidebar-link" style="color: #555; border: 1px solid #ccc;">
                    &larr; Xem Trang Khách
                </a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="sidebar-link" style="color: #555;">
                    Đăng Xuất
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
            
            <!-- NỘI DUNG CHÍNH -->
            <div class="admin-content">
                @yield('content')
            </div>

        </div>
    </body>
</html>

