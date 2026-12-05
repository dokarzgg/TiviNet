<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use App\Models\Product;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pada deploy serverless/edge (seperti Wasmer), jalankan migrasi + seeder awal otomatis sekali jika tabel belum ada.
        if (app()->isProduction() && ! app()->runningInConsole()) {
            try {
                if (! Schema::hasTable('sessions') || ! Schema::hasTable('users')) {
                    Artisan::call('migrate', ['--force' => true]);
                    Artisan::call('db:seed', ['--force' => true]);
                }
            } catch (Throwable) {
                // Abaikan agar error koneksi database asli tetap tampil jelas jika konfigurasi DB belum sesuai.
            }
        }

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
