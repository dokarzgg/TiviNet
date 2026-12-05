{{-- Logo perusahaan: prioritas logo upload dari database, lalu public/images/logo.png, lalu SVG bawaan. --}}
@php($uid = $uid ?? 'logo')
@php($size = $size ?? 36)
@php($light = ($variant ?? '') === 'light')
@php($companyName = $company->name ?? config('company.name'))
@if (! empty($company?->logo_url))
    <img src="{{ $company->logo_url }}" alt="Logo {{ $companyName }}" height="{{ $size }}" style="height: {{ $size }}px; width: auto;" class="rounded-lg object-contain">
@elseif (file_exists(public_path('images/logo.png')))
    <img src="{{ asset('images/logo.png') }}" alt="Logo {{ $companyName }}" height="{{ $size }}" style="height: {{ $size }}px; width: auto;">
@else
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo {{ $companyName }}">
        <rect width="48" height="48" rx="10" fill="{{ $light ? '#1d4ed8' : '#0b1f3a' }}"/>
        <g fill="none" stroke="#fff" stroke-width="3.2" stroke-linecap="round">
            <path d="M9 21c8.5-8 21.5-8 30 0" opacity=".6"/>
            <path d="M14.5 27c5.5-5 14.5-5 19 0" opacity=".85"/>
            <path d="M20 33c2.5-2.2 5.5-2.2 8 0"/>
        </g>
        <circle cx="24" cy="39" r="2.6" fill="#fff"/>
    </svg>
@endif
