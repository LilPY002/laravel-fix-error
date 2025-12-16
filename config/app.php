<?php

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;

return [

    /*
    |--------------------------------------------------------------------------
    | Tên Ứng Dụng (Application Name)
    |--------------------------------------------------------------------------
    | Lấy từ biến APP_NAME trong file .env
    */
    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Môi Trường Ứng Dụng (Application Environment)
    |--------------------------------------------------------------------------
    | Lấy từ biến APP_ENV trong file .env
    */
    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Chế độ Debug (Debug Mode)
    |--------------------------------------------------------------------------
    | Lấy từ biến APP_DEBUG trong file .env. Rất quan trọng khi phát triển (development).
    */
    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL Ứng Dụng (Application URL)
    |--------------------------------------------------------------------------
    | Lấy từ biến APP_URL trong file .env.
    */
    'url' => env('APP_URL', 'http://localhost'),

    'asset_url' => env('ASSET_URL'),

    /*
    |--------------------------------------------------------------------------
    | Timezone Ứng Dụng
    |--------------------------------------------------------------------------
    | Múi giờ mặc định cho ứng dụng. Asia/Ho_Chi_Minh là múi giờ Việt Nam.1
    */
    'timezone' => 'Asia/Ho_Chi_Minh', 

    /*
    |--------------------------------------------------------------------------
    | Ngôn ngữ Ứng Dụng (Application Locale)
    |--------------------------------------------------------------------------
    | Ngôn ngữ mặc định cho ứng dụng.
    */
    'locale' => env('APP_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Dự phòng Ngôn ngữ (Application Fallback Locale)
    |--------------------------------------------------------------------------
    */
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
    
    /*
    |--------------------------------------------------------------------------
    | Key Mã hóa (Encryption Key)
    |--------------------------------------------------------------------------
    */
    'key' => env('APP_KEY'),

    'cipher' => 'AES-256-CBC',

    /*
    |--------------------------------------------------------------------------
    | Tự động Phát hiện Dịch vụ (Autoloaded Service Providers)
    |--------------------------------------------------------------------------
    | Khai báo các nhà cung cấp dịch vụ (Service Providers) cho ứng dụng.
    */
    'providers' => ServiceProvider::defaultProviders()->merge([
        /*
         * Các Service Providers của Bên thứ ba (Third Party Service Providers)
         * Ví dụ:
         * App\Providers\ComposerServiceProvider::class, // (Provider bạn vừa tạo)
         */
    ])->toArray(),

    /*
    |--------------------------------------------------------------------------
    | Aliases cho Facade
    |--------------------------------------------------------------------------
    | Đây là các tên tắt (shortcuts) cho các class phổ biến.
    */
    'aliases' => Facade::defaultAliases()->merge([
        'App' => Illuminate\Support\Facades\App::class,
        'Auth' => Illuminate\Support\Facades\Auth::class,
        'DB' => Illuminate\Support\Facades\DB::class,
        'File' => Illuminate\Support\Facades\File::class,
        'Route' => Illuminate\Support\Facades\Route::class,
        'Session' => Illuminate\Support\Facades\Session::class,
        'Storage' => Illuminate\Support\Facades\Storage::class,
        'URL' => Illuminate\Support\Facades\URL::class,
    ])->toArray(),

];