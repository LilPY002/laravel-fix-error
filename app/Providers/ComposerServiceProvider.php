<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use Illuminate\Support\Facades\View;

class ComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
  public function boot(): void
{
    // Gắn dữ liệu $categories vào mọi view sử dụng layout chính (store.blade.php, etc.)
    View::composer('layouts.store', function ($view) {
        $categories = Category::orderBy('name')->get();
        $view->with('categories', $categories);
    });
}
}
