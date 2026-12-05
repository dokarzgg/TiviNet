<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Support\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Daftar artikel dengan pencarian dan filter status.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $articles = Article::query()
            ->with('author:id,name')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['draft', 'publish'], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.articles.create');
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['slug'] = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : Article::generateUniqueSlug($data['title']);

        if ($data['status'] === 'publish' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $data['image'] = ImageStorage::store($request->file('image'), 'articles');
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : Article::generateUniqueSlug($data['title'], $article->id);

        if ($data['status'] === 'publish' && empty($data['published_at'])) {
            $data['published_at'] = $article->published_at ?? now();
        }

        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            ImageStorage::delete($article->image);
            $data['image'] = null;
        } else {
            $data['image'] = ImageStorage::replace(
                $article->image,
                $request->file('image'),
                'articles'
            );
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        ImageStorage::delete($article->image);
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
