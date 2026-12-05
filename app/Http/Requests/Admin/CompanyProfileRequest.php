<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CompanyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:150'],
            'short_name'       => ['required', 'string', 'max:50'],
            'tagline'          => ['required', 'string', 'max:255'],
            'description'      => ['required', 'string'],
            'vision'           => ['required', 'string'],
            'mission'          => ['required', 'string'],
            'address'          => ['required', 'string', 'max:500'],
            'maps_url'         => ['nullable', 'url', 'max:500'],
            'phone'            => ['nullable', 'string', 'max:30'],
            'whatsapp'         => ['required', 'string', 'max:30'],
            'whatsapp_display' => ['required', 'string', 'max:30'],
            'email'            => ['required', 'email', 'max:150'],
            'hours'            => ['nullable', 'string', 'max:120'],
            'logo'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'instagram'        => ['nullable', 'url', 'max:255'],
            'facebook'         => ['nullable', 'url', 'max:255'],
            'tiktok'           => ['nullable', 'url', 'max:255'],
            'youtube'          => ['nullable', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format :attribute tidak valid.',
            'url'      => 'Format URL :attribute tidak valid (awalan http:// atau https://).',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => 'Format :attribute harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'max'      => ':attribute melebihi batas maksimal.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'             => 'Nama perusahaan',
            'short_name'       => 'Nama singkat',
            'tagline'          => 'Tagline',
            'description'      => 'Deskripsi perusahaan',
            'vision'           => 'Visi',
            'mission'          => 'Misi',
            'address'          => 'Alamat',
            'maps_url'         => 'Tautan Google Maps',
            'phone'            => 'Telepon',
            'whatsapp'         => 'Nomor WhatsApp (internasional)',
            'whatsapp_display' => 'Nomor WhatsApp (tampilan)',
            'email'            => 'Email',
            'hours'            => 'Jam layanan',
            'logo'             => 'Logo perusahaan',
            'instagram'        => 'Instagram',
            'facebook'         => 'Facebook',
            'tiktok'           => 'TikTok',
            'youtube'          => 'YouTube',
        ];
    }
}
