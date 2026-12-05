<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory, HasUniqueSlug;

    public const STATUSES = [
        'draft'   => 'Draft',
        'publish' => 'Publish',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /** Relasi ke admin penulis artikel. */
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Hanya artikel yang sudah berstatus publish. */
    public function scopePublished($query)
    {
        return $query->where('status', 'publish');
    }

    /** URL gambar sampul artikel. */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . ltrim($this->image, '/')) : null;
    }

    /** Ringkasan singkat artikel untuk tampilan kartu/daftar. */
    public function getSummaryAttribute(): string
    {
        if (filled($this->excerpt)) {
            return $this->excerpt;
        }

        return Str::limit(trim(strip_tags((string) $this->content)), 150);
    }
}
