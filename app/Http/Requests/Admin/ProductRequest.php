<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        }
    }

    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name'          => ['required', 'string', 'max:120'],
            'slug'          => ['nullable', 'string', 'max:150', Rule::unique('products', 'slug')->ignore($productId)],
            'category'      => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'speed_mbps'    => ['required', 'integer', 'min:1', 'max:10000'],
            'price'         => ['required', 'integer', 'min:0'],
            'summary'       => ['required', 'string', 'max:255'],
            'description'   => ['required', 'string'],
            'features_text' => ['nullable', 'string'],
            'icon'          => ['nullable', 'string', 'max:60'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'        => ['required', Rule::in(['aktif', 'nonaktif'])],
            'is_featured'   => ['nullable', 'boolean'],
            'is_popular'    => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'  => ':attribute wajib diisi.',
            'integer'   => ':attribute harus berupa angka bulat.',
            'min'       => ':attribute minimal :min.',
            'max'       => ':attribute terlalu besar.',
            'unique'    => ':attribute sudah digunakan paket lain.',
            'in'        => 'Pilihan :attribute tidak valid.',
            'image'     => ':attribute harus berupa file gambar.',
            'mimes'     => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'          => 'Nama paket',
            'slug'          => 'Slug URL',
            'category'      => 'Kategori',
            'speed_mbps'    => 'Kecepatan (Mbps)',
            'price'         => 'Harga per bulan',
            'summary'       => 'Ringkasan singkat',
            'description'   => 'Deskripsi lengkap',
            'features_text' => 'Daftar fitur',
            'icon'          => 'Ikon Bootstrap',
            'image'         => 'Gambar paket',
            'status'        => 'Status',
        ];
    }
}
