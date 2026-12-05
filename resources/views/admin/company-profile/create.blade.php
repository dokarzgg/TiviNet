@extends('layouts.admin')

@section('title', 'Buat Profil Perusahaan')
@section('subtitle', 'Simpan profil perusahaan ke database untuk ditampilkan di website.')

@section('content')
<div class="card-soft p-6 sm:p-8">
    <form method="POST" action="{{ route('admin.company-profile.store') }}" enctype="multipart/form-data" novalidate class="space-y-6">
        @csrf
        @include('admin.company-profile._form')

        <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Simpan Profil
            </button>
            <a href="{{ route('admin.company-profile.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
