<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CompanyProfileController as AdminCompanyProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\InstallationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');

Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Pendaftaran pasang WiFi baru (dari popup produk)
Route::post('/pendaftaran', [InstallationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('install.store');

// Autentikasi Manual (Session Laravel)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman Administrator (dilindungi Middleware auth + IsAdmin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('company-profile', AdminCompanyProfileController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['company-profile' => 'companyProfile']);

    Route::resource('articles', AdminArticleController::class)->except(['show']);
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::resource('galleries', AdminGalleryController::class)->except(['show']);

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/products/pdf', [AdminReportController::class, 'productsPdf'])->name('reports.products.pdf');
});

// Fallback penyajian gambar upload dari storage/app/public bila symlink public/storage belum tersedia di server deploy.
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);

    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if ($disk->exists($path)) {
        return response()->file($disk->path($path));
    }

    // Jika file bawaan seeder belum tersedia di storage (misalnya di filesystem serverless), ambil dari aset seeder.
    $sampleFile = database_path('seeders/sample-images/' . basename($path));
    if (preg_match('/^(articles|galleries)\/[a-z0-9._-]+$/i', $path) && is_file($sampleFile)) {
        return response()->file($sampleFile);
    }

    abort(404);
})->where('path', '.*');
