@if ($errors->any())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
        Mohon periksa kembali isian galeri Anda.
    </div>
@endif

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="title" class="label">Judul Foto <span class="text-red-600">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $gallery->title ?? '') }}" required class="field {{ $errors->has('title') ? 'field-error' : '' }}">
        @error('title') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="label">Kategori <span class="font-normal text-slate-600">(opsional)</span></label>
        <input type="text" id="category" name="category" value="{{ old('category', $gallery->category ?? '') }}" placeholder="Instalasi, Infrastruktur, Perangkat" class="field {{ $errors->has('category') ? 'field-error' : '' }}">
        @error('category') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="label">Keterangan</label>
        <textarea id="description" name="description" rows="3" class="field {{ $errors->has('description') ? 'field-error' : '' }}">{{ old('description', $gallery->description ?? '') }}</textarea>
        @error('description') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2 rounded-lg border border-slate-200 bg-slate-50 p-4">
        <label for="image" class="label">
            File Gambar (JPG, PNG, WEBP, maks 2 MB)
            @if (empty($gallery))
                <span class="text-red-600">*</span>
            @endif
        </label>
        @if (! empty($gallery) && $gallery->image_url)
            <div class="mb-3">
                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="h-32 w-56 rounded-lg border border-slate-200 object-cover">
                <p class="mt-1 text-xs text-slate-600">Unggah gambar baru jika ingin mengganti foto saat ini.</p>
            </div>
        @endif
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" @required(empty($gallery))
               class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-[#1d4ed8] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#1e40af]">
        @error('image') <p class="error-text">{{ $message }}</p> @enderror
    </div>
</div>
