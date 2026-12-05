<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Helper terpusat untuk menyimpan, mengganti, dan menghapus gambar di disk public.
 */
class ImageStorage
{
    /** Menyimpan file baru ke folder tertentu di storage/app/public. */
    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }

    /** Mengganti gambar lama jika ada file baru yang diunggah. */
    public static function replace(?string $oldPath, ?UploadedFile $newFile, string $directory): ?string
    {
        if (! $newFile) {
            return $oldPath;
        }

        self::delete($oldPath);

        return self::store($newFile, $directory);
    }

    /** Menghapus file gambar lama dari storage jika masih ada. */
    public static function delete(?string $path): void
    {
        if (filled($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
