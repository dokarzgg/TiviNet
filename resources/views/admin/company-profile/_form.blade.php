@php
    $p = $companyProfile ?? $defaults;
@endphp

@if ($errors->any())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
        Mohon periksa kembali isian formulir di bawah ini.
    </div>
@endif

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="label">Nama Perusahaan <span class="text-red-600">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $p->name) }}" required class="field {{ $errors->has('name') ? 'field-error' : '' }}">
        @error('name') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="short_name" class="label">Nama Singkat (Logo Header) <span class="text-red-600">*</span></label>
        <input type="text" id="short_name" name="short_name" value="{{ old('short_name', $p->short_name) }}" required class="field {{ $errors->has('short_name') ? 'field-error' : '' }}">
        @error('short_name') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="tagline" class="label">Tagline <span class="text-red-600">*</span></label>
        <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $p->tagline) }}" required class="field {{ $errors->has('tagline') ? 'field-error' : '' }}">
        @error('tagline') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="label">Deskripsi Perusahaan <span class="text-red-600">*</span></label>
        <textarea id="description" name="description" rows="4" required class="field {{ $errors->has('description') ? 'field-error' : '' }}">{{ old('description', $p->description) }}</textarea>
        @error('description') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="vision" class="label">Visi <span class="text-red-600">*</span></label>
        <textarea id="vision" name="vision" rows="3" required class="field {{ $errors->has('vision') ? 'field-error' : '' }}">{{ old('vision', $p->vision) }}</textarea>
        @error('vision') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="mission" class="label">Misi (satu poin per baris) <span class="text-red-600">*</span></label>
        <textarea id="mission" name="mission" rows="4" required class="field {{ $errors->has('mission') ? 'field-error' : '' }}">{{ old('mission', $p->mission) }}</textarea>
        @error('mission') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="label">Email <span class="text-red-600">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $p->email) }}" required class="field {{ $errors->has('email') ? 'field-error' : '' }}">
        @error('email') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="phone" class="label">Nomor Telepon</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $p->phone) }}" class="field {{ $errors->has('phone') ? 'field-error' : '' }}">
        @error('phone') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="whatsapp_display" class="label">Nomor WhatsApp Tampilan <span class="text-red-600">*</span></label>
        <input type="text" id="whatsapp_display" name="whatsapp_display" value="{{ old('whatsapp_display', $p->whatsapp_display) }}" placeholder="0822748399" required class="field {{ $errors->has('whatsapp_display') ? 'field-error' : '' }}">
        @error('whatsapp_display') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="whatsapp" class="label">Nomor WhatsApp Internasional (62...) <span class="text-red-600">*</span></label>
        <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $p->whatsapp) }}" placeholder="62822748399" required class="field {{ $errors->has('whatsapp') ? 'field-error' : '' }}">
        @error('whatsapp') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="hours" class="label">Jam Layanan</label>
        <input type="text" id="hours" name="hours" value="{{ old('hours', $p->hours) }}" placeholder="Setiap hari, 08.00 - 21.00 WIB" class="field {{ $errors->has('hours') ? 'field-error' : '' }}">
        @error('hours') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="maps_url" class="label">Tautan Google Maps</label>
        <input type="url" id="maps_url" name="maps_url" value="{{ old('maps_url', $p->maps_url) }}" placeholder="https://maps.google.com/..." class="field {{ $errors->has('maps_url') ? 'field-error' : '' }}">
        @error('maps_url') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="address" class="label">Alamat Lengkap <span class="text-red-600">*</span></label>
        <textarea id="address" name="address" rows="2" required class="field {{ $errors->has('address') ? 'field-error' : '' }}">{{ old('address', $p->address) }}</textarea>
        @error('address') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2 rounded-lg border border-slate-200 bg-slate-50 p-4">
        <label for="logo" class="label">Upload Logo Perusahaan (JPG, PNG, WEBP, maks 2 MB)</label>
        @if (! empty($companyProfile) && $companyProfile->logo_url)
            <div class="mb-3 flex flex-wrap items-center gap-4">
                <img src="{{ $companyProfile->logo_url }}" alt="Logo saat ini" class="h-14 w-auto rounded-lg border border-slate-200 bg-white p-1.5">
                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-700">
                    <input type="checkbox" name="remove_logo" value="1" class="size-4 rounded border-red-300">
                    <span>Hapus logo saat ini dan pakai logo vektor bawaan</span>
                </label>
            </div>
        @endif
        <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-[#1d4ed8] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#1e40af]">
        @error('logo') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="instagram" class="label">URL Instagram</label>
        <input type="url" id="instagram" name="instagram" value="{{ old('instagram', $p->instagram) }}" placeholder="https://instagram.com/..." class="field {{ $errors->has('instagram') ? 'field-error' : '' }}">
        @error('instagram') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="facebook" class="label">URL Facebook</label>
        <input type="url" id="facebook" name="facebook" value="{{ old('facebook', $p->facebook) }}" placeholder="https://facebook.com/..." class="field {{ $errors->has('facebook') ? 'field-error' : '' }}">
        @error('facebook') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="tiktok" class="label">URL TikTok</label>
        <input type="url" id="tiktok" name="tiktok" value="{{ old('tiktok', $p->tiktok) }}" placeholder="https://tiktok.com/@..." class="field {{ $errors->has('tiktok') ? 'field-error' : '' }}">
        @error('tiktok') <p class="error-text">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="youtube" class="label">URL YouTube</label>
        <input type="url" id="youtube" name="youtube" value="{{ old('youtube', $p->youtube) }}" placeholder="https://youtube.com/@..." class="field {{ $errors->has('youtube') ? 'field-error' : '' }}">
        @error('youtube') <p class="error-text">{{ $message }}</p> @enderror
    </div>
</div>
