@php
    $featuresValue = old('features_text', isset($product) && is_array($product->features) ? implode("\n", $product->features) : '');
@endphp

@if ($errors->any())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
        Mohon periksa kembali isian paket produk Anda.
    </div>
@endif

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="label">Nama Paket <span class="text-red-600">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" placeholder="Contoh: Tivi Express" required class="field {{ $errors->has('name') ? 'field-error' : '' }}">
        @error('name') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="slug" class="label">Slug URL <span class="font-normal text-slate-600">(opsional, otomatis dari nama)</span></label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug ?? '') }}" placeholder="tivi-express-75-mbps" class="field {{ $errors->has('slug') ? 'field-error' : '' }}">
        @error('slug') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="label">Kategori <span class="text-red-600">*</span></label>
        <select id="category" name="category" required class="field {{ $errors->has('category') ? 'field-error' : '' }}">
            @foreach ($categories as $key => $meta)
                <option value="{{ $key }}" @selected(old('category', $product->category ?? 'rumahan') === $key)>{{ $meta['label'] }}</option>
            @endforeach
        </select>
        @error('category') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="label">Status <span class="text-red-600">*</span></label>
        <select id="status" name="status" required class="field {{ $errors->has('status') ? 'field-error' : '' }}">
            <option value="aktif" @selected(old('status', $product->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $product->status ?? '') === 'nonaktif')>Nonaktif</option>
        </select>
        @error('status') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="speed_mbps" class="label">Kecepatan (Mbps) <span class="text-red-600">*</span></label>
        <input type="number" id="speed_mbps" name="speed_mbps" min="1" max="10000" value="{{ old('speed_mbps', $product->speed_mbps ?? '') }}" required class="field {{ $errors->has('speed_mbps') ? 'field-error' : '' }}">
        @error('speed_mbps') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="price" class="label">Harga per Bulan (Rupiah) <span class="text-red-600">*</span></label>
        <input type="number" id="price" name="price" min="0" step="1000" value="{{ old('price', $product->price ?? '') }}" required class="field {{ $errors->has('price') ? 'field-error' : '' }}">
        @error('price') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="summary" class="label">Ringkasan Singkat <span class="text-red-600">*</span></label>
        <input type="text" id="summary" name="summary" value="{{ old('summary', $product->summary ?? '') }}" required class="field {{ $errors->has('summary') ? 'field-error' : '' }}">
        @error('summary') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="label">Deskripsi Lengkap <span class="text-red-600">*</span></label>
        <textarea id="description" name="description" rows="4" required class="field {{ $errors->has('description') ? 'field-error' : '' }}">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="features_text" class="label">Daftar Fitur / Keunggulan (satu baris per poin)</label>
        <textarea id="features_text" name="features_text" rows="4" placeholder="Cocok untuk 4-6 perangkat&#10;Kuota tanpa batas (unlimited)&#10;Router WiFi disediakan" class="field {{ $errors->has('features_text') ? 'field-error' : '' }}">{{ $featuresValue }}</textarea>
        @error('features_text') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="icon" class="label">Kelas Ikon Bootstrap <span class="font-normal text-slate-600">(opsional)</span></label>
        <input type="text" id="icon" name="icon" value="{{ old('icon', $product->icon ?? 'bi-wifi') }}" placeholder="bi-wifi" class="field {{ $errors->has('icon') ? 'field-error' : '' }}">
        @error('icon') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap items-center gap-6 pt-6">
        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-ink">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false)) class="size-4 rounded border-slate-300 text-[#1d4ed8]">
            <span>Tampilkan di Beranda</span>
        </label>
        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-ink">
            <input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $product->is_popular ?? false)) class="size-4 rounded border-slate-300 text-[#1d4ed8]">
            <span>Tandai "Terlaris"</span>
        </label>
    </div>

    <div class="md:col-span-2 rounded-lg border border-slate-200 bg-slate-50 p-4">
        <label for="image" class="label">Gambar Paket (opsional, JPG, PNG, WEBP, maks 2 MB)</label>
        @if (! empty($product) && $product->image_url)
            <div class="mb-3 flex flex-wrap items-center gap-4">
                <img src="{{ $product->image_url }}" alt="Preview gambar produk" class="h-24 w-36 rounded-lg border border-slate-200 object-cover">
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
