<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Daftar paket layanan WiFi dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $category = $request->query('category');
        $status = $request->query('status');

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%");
                });
            })
            ->when(array_key_exists((string) $category, Product::CATEGORIES), fn ($q) => $q->where('category', $category))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('speed_mbps')
            ->paginate(8)
            ->withQueryString();

        $categories = Product::CATEGORIES;

        return view('admin.products.index', compact('products', 'categories', 'search', 'category', 'status'));
    }

    public function create(): View
    {
        $categories = Product::CATEGORIES;

        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $this->preparePayload($request);

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'products');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Paket produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = Product::CATEGORIES;

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->preparePayload($request, $product);

        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            ImageStorage::delete($product->image);
            $data['image'] = null;
        } else {
            $data['image'] = ImageStorage::replace(
                $product->image,
                $request->file('image'),
                'products'
            );
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Paket produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        ImageStorage::delete($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Paket produk berhasil dihapus.');
    }

    /**
     * Menyiapkan field turunan (slug, fitur array, icon default, dan boolean toggle).
     */
    private function preparePayload(ProductRequest $request, ?Product $existing = null): array
    {
        $validated = $request->validated();

        $features = preg_split('/\r\n|\r|\n/', (string) ($validated['features_text'] ?? '')) ?: [];
        $features = array_values(array_filter(array_map('trim', $features)));

        $slug = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Product::generateUniqueSlug($validated['name'] . '-' . $validated['speed_mbps'] . '-mbps', $existing?->id, 'paket');

        unset($validated['features_text'], $validated['image']);

        return array_merge($validated, [
            'slug'        => $slug,
            'features'    => $features,
            'icon'        => filled($validated['icon'] ?? null) ? $validated['icon'] : (Product::CATEGORIES[$validated['category']]['icon'] ?? 'bi-wifi'),
            'is_featured' => $request->boolean('is_featured'),
            'is_popular'  => $request->boolean('is_popular'),
        ]);
    }
}
