<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App; // ★ 1. この行を追加します

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ★ 2. bootメソッド内にこの行を追加します
        // アプリケーション起動時にロケールをenに強制固定する
        App::setLocale('en');
    }
}