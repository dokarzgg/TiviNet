@extends('layouts.admin')

@section('title', 'Tambah Produk / Paket WiFi')
@section('subtitle', 'Buat paket internet WiFi baru untuk ditampilkan kepada pelanggan.')

@section('content')
<div class="card-soft p-6 sm:p-8">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" novalidate class="space-y-6">
        @csrf
        @include('admin.products._form')

        <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Simpan Produk
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
