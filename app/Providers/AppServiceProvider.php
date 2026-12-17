<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

/**
 * مزوّد الخدمات الرئيسي للتطبيق.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // يدعم MySQL / MariaDB القديمة (فهارس utf8mb4)
        Schema::defaultStringLength(191);

        // أسماء الأيام والشهور بالعربي في الواجهة (translatedFormat)
        Carbon::setLocale(config('app.locale', 'ar'));
    }
}
