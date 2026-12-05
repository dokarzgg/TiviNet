@extends('layouts.admin')

@section('title', 'Ubah Produk / Paket WiFi')
@section('subtitle', 'Perbarui detail kecepatan, harga, fitur, gambar, dan status paket.')

@section('content')
<div class="card-soft p-6 sm:p-8">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" novalidate class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.products._form')

        <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Kembali</a>
        </div>
    </form>
</div>
@endsection
