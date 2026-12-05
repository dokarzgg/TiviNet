<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Menampilkan halaman galeri foto dari database dengan filter kategori & pagination.
     */
    public function index(Request $request): View
    {
        $category = trim((string) $request->query('kategori'));

        $categories = Gallery::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $galleries = Gallery::query()
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.galleries', compact('galleries', 'categories', 'category'));
    }
}
