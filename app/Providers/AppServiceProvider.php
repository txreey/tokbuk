<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // <- pastikan ada ini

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
        // Pilih salah satu yang cocok dengan versi Bootstrap / Laravel kamu:

        // 1) Gunakan default Bootstrap (umum & kompatibel)
        Paginator::useBootstrap();

        // 2) Kalau project kamu pakai Bootstrap 5 dan Laravel mendukung, pakai ini:
        // Paginator::useBootstrapFive();

        // 3) Kalau pakai Tailwind (default Laravel terkadang), pakai:
        // Paginator::useTailwind();
    }
}
