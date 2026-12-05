<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1f3a">
    <title>Login Administrator - {{ $company->name ?? config('company.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col justify-center bg-cloud px-4 py-10 text-slate-800">
    <div class="mx-auto w-full max-w-md">
        <div class="mb-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-xl font-bold tracking-tight text-ink">
                @include('partials.logo', ['uid' => 'login', 'size' => 36])
                <span>{{ $company->name ?? config('company.name') }}</span>
            </a>
            <p class="mt-2 text-sm text-slate-600">Masuk ke Panel Administrator Website</p>
        </div>

        <div class="card-soft p-6 sm:p-8">
            <h1 class="mb-1 text-2xl font-bold text-ink">Login Admin</h1>
            <p class="mb-6 text-sm text-slate-600">Gunakan akun administrator untuk mengelola konten website.</p>

            @if (session('status'))
                <div class="mb-5 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" novalidate class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="label">Email <span class="text-red-600">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@example.com"
                        class="field {{ $errors->has('email') ? 'field-error' : '' }}"
                    >
                    @error('email')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="label">Kata Sandi <span class="text-red-600">*</span></label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="field {{ $errors->has('password') ? 'field-error' : '' }}"
                    >
                    @error('password')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-slate-700">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-4 rounded border-slate-300 text-[#1d4ed8]">
                        <span>Ingat sesi saya</span>
                    </label>
                    <a href="{{ route('home') }}" class="font-semibold text-[#1d4ed8] hover:underline">
                        Kembali ke Beranda
                    </a>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-full">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
    </div>
</body>
</html>
