<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
    ];

    /** URL gambar galeri di storage publik. */
    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . ltrim($this->image, '/'));
    }
}
