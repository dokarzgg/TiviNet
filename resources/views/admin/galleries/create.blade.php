@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')
@section('subtitle', 'Unggah gambar dokumentasi baru ke galeri Tivinet.')

@section('content')
<div class="card-soft p-6 sm:p-8">
    <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" novalidate class="space-y-6">
        @csrf
        @include('admin.galleries._form')

        <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Simpan Foto
            </button>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
