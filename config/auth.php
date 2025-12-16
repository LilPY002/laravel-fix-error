<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | [Giữ nguyên]
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards (Bộ bảo vệ)
    |--------------------------------------------------------------------------
    |
    | Cấu hình các "Guard" (phiên đăng nhập). Thêm 'admin' guard mới.
    |
    */

    'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    // --- THÊM ĐOẠN NÀY ---
    'admin' => [
        'driver' => 'session',
        'provider' => 'admins', // Lưu ý: providers số nhiều
    ],
],
    /*
    |--------------------------------------------------------------------------
    | User Providers (Nhà cung cấp người dùng)
    |--------------------------------------------------------------------------
    |
    | Cấu hình cách lấy dữ liệu người dùng từ database (Model nào, bảng nào).
    | Thêm 'admins' provider mới.
    |
    */

    'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],
    // --- THÊM ĐOẠN NÀY ---
    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class, // Phải chắc chắn bạn có Model Admin
    ],
],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | [Thêm cấu hình 'admins' để Quản trị viên có thể reset mật khẩu riêng]
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],

        // Cấu hình MỚI cho reset mật khẩu Admin
        'admins' => [
            'provider' => 'admins',
            'table' => 'admin_password_reset_tokens', // Bạn nên tạo bảng này riêng nếu cần
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | [Giữ nguyên]
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];