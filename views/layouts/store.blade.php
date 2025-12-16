<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'InTheSky'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-white">
            
            <nav class="bg-white dark:bg-gray-100 border-b border-gray-200 shadow-sm sticky top-0 z-50 transition-all duration-300">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between h-20">
                        
                        <div class="flex-shrink-0 z-10">
                            <a href="/">
                                <h1 class="text-2xl font-extrabold text-gray-900 tracking-wide nav-logo">
                                    InTheSky
                                </h1>
                            </a>
                        </div>

                        <div class="absolute inset-x-0 top-0 h-full flex items-center justify-center pointer-events-none">
                            <div class="hidden sm:flex items-center gap-10 pointer-events-auto">
                                <a href="/products" class="nav-link">SẢN PHẨM</a>
                                
                                {{-- Vòng lặp hiển thị Danh mục từ Database --}}
                                @isset($categories)
                                    @foreach($categories as $category)
                                        <a href="/products?category={{ $category->slug }}" class="nav-link">{{ strtoupper($category->name) }}</a>
                                    @endforeach
                                @endisset

                                <a href="/contact" class="nav-link">LIÊN HỆ</a>
                            </div>
                        </div>

                        <div class="flex items-center space-x-6 nav-icons z-10">
                            
                            <form action="/products" method="GET" class="flex items-center">
                                <button type="submit" title="Tìm kiếm" class="text-gray-700 hover:text-gray-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>                                            
                                </button>
                            </form>

                            @php $cartCount = count(session('cart', [])); @endphp
                            <a href="{{ route('cart.index') }}" title="Giỏ hàng" class="relative text-gray-700 hover:text-gray-900">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.023.832l.534 3.532c.008.056.024.111.058.16l.809 1.22A10.038 10.038 0 0 0 12 19.388c2.97 0 5.767-1.119 7.85-3.078l.808-1.22c.034-.049.05-.104.058-.16l.534-3.532c.068-.489.513-.832 1.023-.832H21.75M12 19.388l.011 0a9.75 9.75 0 0 1-7.85-.933M6.75 12h10.5" />
                                </svg>
                                @if ($cartCount > 0)
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full text-xs w-4 h-4 flex items-center justify-center font-bold">
                                        {{ $cartCount }}
                                    </span>
                                @else
                                    <span class="absolute -top-2 -right-2 bg-gray-400 text-white rounded-full text-xs w-4 h-4 flex items-center justify-center font-bold">
                                        0
                                    </span>
                                @endif
                            </a>
                            
                            @auth
                                <a href="{{ route('dashboard') }}" title="Tài khoản" class="text-gray-700 hover:text-gray-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                </a>
                            @else
                                <a href="{{ route('login') }}" title="Đăng nhập" class="text-gray-700 hover:text-gray-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                    </svg>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>
            <main>
                @yield('content')
            </main>
            
            <footer class="bg-black text-white pt-16 pb-8 mt-20">
                <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8 text-sm">
                    <div>
                        <h3 class="font-bold text-lg mb-4 tracking-wider">InTheSky</h3>
                        <p class="text-gray-400 leading-relaxed">
                            Nơi phong cách gặp gỡ sự tinh tế. <br>
                            Chúng tôi mang đến những sản phẩm thời trang chất lượng nhất.
                        </p>
                    </div>
                    <div>
                        <h3 class="font-bold mb-4 tracking-wider">LIÊN KẾT</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="/" class="hover:text-white">Trang Chủ</a></li>
                            <li><a href="/products" class="hover:text-white">Sản Phẩm</a></li>
                            <li><a href="/contact" class="hover:text-white">Liên Hệ</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold mb-4 tracking-wider">HỖ TRỢ</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#" class="hover:text-white">Chính sách đổi trả</a></li>
                            <li><a href="#" class="hover:text-white">Hướng dẫn chọn size</a></li>
                            <li><a href="#" class="hover:text-white">Phí vận chuyển</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold mb-4 tracking-wider">ĐĂNG KÝ NHẬN TIN</h3>
                        <p class="text-gray-400 mb-4">Nhận thông tin về sản phẩm mới nhất.</p>
                        <div class="flex">
                            <input type="email" placeholder="Email của bạn" class="bg-gray-800 border-none text-white px-4 py-2 w-full focus:ring-1 focus:ring-white outline-none">
                            <button class="bg-white text-black px-4 py-2 font-bold">OK</button>
                        </div>
                    </div>
                </div>
                
                <div class="text-center text-gray-600 mt-16 border-t border-gray-800 pt-8 text-xs">
                    &copy; 2025 InTheSky. Designed with Laravel. <a href="/admin/products" class="hover:text-gray-400 ml-2">[Admin Area]</a>
                </div>
            </footer>
        </div>
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800, // Thời gian hiệu ứng (ms)
        offset: 100,   // Khoảng cách bắt đầu chạy
        once: true,    // Chỉ chạy 1 lần khi cuộn xuống
    });
</script>
    </body>
</html>