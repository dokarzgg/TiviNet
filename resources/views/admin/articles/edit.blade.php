@extends('layouts.admin')

@section('title', 'Ubah Artikel')
@section('subtitle', 'Perbarui isi artikel, gambar sampul, atau status terbit.')

@section('content')
<div class="card-soft p-6 sm:p-8">
    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" novalidate class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.articles._form')

        <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-outline">Kembali</a>
        </div>
    </form>
</div>
@endsection
