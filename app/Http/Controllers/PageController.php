<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        // 5 paket aktif yang tampil di beranda (urut dari kecepatan terendah).
        $featured = Product::active()
            ->where('is_featured', true)
            ->orderBy('speed_mbps')
            ->take(5)
            ->get();

        // 3 artikel terbaru yang sudah terbit untuk ditampilkan di beranda.
        $latestArticles = Article::published()
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->take(3)
            ->get();

        return view('pages.home', compact('featured', 'latestArticles'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
