<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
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
        $articleId = $this->route('article')?->id;

        return [
            'title'        => ['required', 'string', 'max:200'],
            'slug'         => ['nullable', 'string', 'max:220', Rule::unique('articles', 'slug')->ignore($articleId)],
            'excerpt'      => ['nullable', 'string', 'max:300'],
            'content'      => ['required', 'string', 'min:20'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'       => ['required', Rule::in(['draft', 'publish'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'min'      => ':attribute minimal :min karakter.',
            'max'      => ':attribute maksimal :max karakter.',
            'unique'   => ':attribute sudah digunakan artikel lain.',
            'in'       => 'Pilihan :attribute tidak valid.',
            'date'     => 'Format :attribute tidak valid.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max'=> 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title'        => 'Judul artikel',
            'slug'         => 'Slug URL',
            'excerpt'      => 'Ringkasan',
            'content'      => 'Isi artikel',
            'image'        => 'Gambar sampul',
            'status'       => 'Status',
            'published_at' => 'Tanggal terbit',
        ];
    }
}
