<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <-- Import kelas Auth

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        // PERBAIKAN: Gunakan Auth::guard('api') untuk memastikan Rate Limiter
        // mencoba mendapatkan pengguna yang diautentikasi via Passport (API Token).
        RateLimiter::for('api', function (Request $request) {
            $user = Auth::guard('api')->user();

            // Gunakan ID pengguna jika login (via API token), atau IP jika tidak login
            return Limit::perMinute(60)->by($user?->id ?: $request->ip());
        });

        $this->routes(function () {
            // Memuat rute API Anda
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Memuat rute Web Anda (tidak relevan untuk API, tapi tetap dipertahankan)
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}