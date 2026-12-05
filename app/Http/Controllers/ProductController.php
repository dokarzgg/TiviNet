<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Daftar paket aktif: 5 produk per halaman -> 10 produk = 2 halaman (1, 2, Berikutnya).
     */
    public function index(): View
    {
        $products = Product::active()->orderBy('speed_mbps')->paginate(5);

        return view('pages.products', compact('products'));
    }
}
