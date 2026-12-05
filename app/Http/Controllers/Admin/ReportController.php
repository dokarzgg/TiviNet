<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Halaman pratinjau laporan data produk sebelum dicetak ke PDF.
     */
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $status = $request->query('status');

        $products = $this->filteredProducts($category, $status);
        $categories = Product::CATEGORIES;

        return view('admin.reports.index', compact('products', 'categories', 'category', 'status'));
    }

    /**
     * Mengekspor data produk ke PDF menggunakan DomPDF.
     */
    public function productsPdf(Request $request): Response
    {
        $category = $request->query('category');
        $status = $request->query('status');

        $products = $this->filteredProducts($category, $status);
        $company = CompanyProfile::current();
        $printedAt = now()->timezone('Asia/Jakarta');

        $pdf = Pdf::loadView('admin.reports.products-pdf', [
            'products'      => $products,
            'company'       => $company,
            'printedAt'     => $printedAt,
            'printedBy'     => $request->user()?->name ?? 'Administrator',
            'filterStatus'  => $status,
            'filterCategory'=> $category ? (Product::CATEGORIES[$category]['label'] ?? $category) : null,
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-produk-' . $printedAt->format('Y-m-d') . '.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }

    private function filteredProducts(?string $category, ?string $status)
    {
        return Product::query()
            ->when(array_key_exists((string) $category, Product::CATEGORIES), fn ($q) => $q->where('category', $category))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('speed_mbps')
            ->get();
    }
}
