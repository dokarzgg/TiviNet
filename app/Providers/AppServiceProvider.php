<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use App\Models\Product;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination memakai tampilan Tailwind buatan sendiri (resources/views/vendor/pagination/tivi.blade.php).
        Paginator::defaultView('vendor.pagination.tivi');

        // Kirim data profil perusahaan dari database ke seluruh layout, halaman, dan komponen.
        View::composer(['layouts.*', 'pages.*', 'partials.*', 'auth.*', 'admin.*'], function ($view) {
            $view->with('company', CompanyProfile::current());
        });

        // Daftar paket aktif untuk pilihan di formulir pendaftaran (popup).
        View::composer('partials.install-modal', function ($view) {
            $view->with(
                'packages',
                Product::active()->orderBy('speed_mbps')->get(['id', 'name', 'speed_mbps', 'price'])
            );
        });
    }
}
