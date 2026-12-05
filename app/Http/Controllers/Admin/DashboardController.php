<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\InstallationRequest;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan statistik data dan aktivitas terbaru untuk admin.
     */
    public function index(): View
    {
        $stats = [
            'articles_total'      => Article::count(),
            'articles_published'  => Article::where('status', 'publish')->count(),
            'products_total'      => Product::count(),
            'products_active'     => Product::where('status', 'aktif')->count(),
            'galleries_total'     => Gallery::count(),
            'installations_total' => InstallationRequest::count(),
            'messages_total'      => ContactMessage::count(),
        ];

        $companyProfile = CompanyProfile::current();
        $recentArticles = Article::latest()->take(5)->get();
        $recentProducts = Product::orderByDesc('updated_at')->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'companyProfile',
            'recentArticles',
            'recentProducts'
        ));
    }
}
