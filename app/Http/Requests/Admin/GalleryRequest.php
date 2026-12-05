<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');

        return [
            'title'       => ['required', 'string', 'max:150'],
            'category'    => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image'       => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'  => ':attribute wajib diisi.',
            'max'       => ':attribute maksimal :max karakter.',
            'image'     => ':attribute harus berupa file gambar.',
            'mimes'     => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title'       => 'Judul foto',
            'category'    => 'Kategori',
            'description' => 'Keterangan',
            'image'       => 'File gambar',
        ];
    }
}
