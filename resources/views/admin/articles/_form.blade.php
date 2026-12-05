@if ($errors->any())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
        Mohon periksa kembali isian artikel Anda.
    </div>
@endif

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="label">Judul Artikel <span class="text-red-600">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $article->title ?? '') }}" required class="field {{ $errors->has('title') ? 'field-error' : '' }}">
        @error('title') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="slug" class="label">Slug URL <span class="font-normal text-slate-600">(opsional, otomatis dari judul)</span></label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $article->slug ?? '') }}" placeholder="tips-memilih-wifi-rumah" class="field {{ $errors->has('slug') ? 'field-error' : '' }}">
        @error('slug') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="status" class="label">Status <span class="text-red-600">*</span></label>
            <select id="status" name="status" required class="field {{ $errors->has('status') ? 'field-error' : '' }}">
                <option value="draft" @selected(old('status', $article->status ?? 'draft') === 'draft')>Draft</option>
                <option value="publish" @selected(old('status', $article->status ?? '') === 'publish')>Publish</option>
            </select>
            @error('status') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="published_at" class="label">Tanggal Publish <span class="font-normal text-slate-600">(opsional)</span></label>
            <input type="datetime-local" id="published_at" name="published_at"
                   value="{{ old('published_at', isset($article) && $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}"
                   class="field {{ $errors->has('published_at') ? 'field-error' : '' }}">
            @error('published_at') <p class="error-text">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="md:col-span-2">
        <label for="excerpt" class="label">Ringkasan Singkat <span class="font-normal text-slate-600">(opsional)</span></label>
        <textarea id="excerpt" name="excerpt" rows="2" class="field {{ $errors->has('excerpt') ? 'field-error' : '' }}">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
        @error('excerpt') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="content" class="label">Isi Artikel <span class="text-red-600">*</span></label>
        <textarea id="content" name="content" rows="8" required class="field {{ $errors->has('content') ? 'field-error' : '' }}">{{ old('content', $article->content ?? '') }}</textarea>
        @error('content') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2 rounded-lg border border-slate-200 bg-slate-50 p-4">
        <label for="image" class="label">Gambar Sampul (JPG, PNG, WEBP, maks 2 MB)</label>
        @if (! empty($article) && $article->image_url)
            <div class="mb-3 flex flex-wrap items-center gap-4">
                <img src="{{ $article->image_url }}" alt="Preview gambar" class="h-24 w-40 rounded-lg border border-slate-200 object-cover">
                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-700">
                    <input type="checkbox" name="remove_image" value="1" class="size-4 rounded border-red-300">
                    <span>Hapus gambar saat ini</span>
                </label>
            </div>
        @endif
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-[#1d4ed8] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#1e40af]">
        @error('image') <p class="error-text">{{ $message }}</p> @enderror
    </div>
</div>
