<?php

namespace App\Services;

use App\Models\Media;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaService
{
    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    /**
     * Validate, re-encode, and convert every uploaded image to WebP in public storage.
     */
    public function storeUploadedImage(
        UploadedFile $file,
        string $category = 'general',
        ?string $title = null,
        ?string $altText = null,
        ?int $userId = null
    ): Media {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            throw new RuntimeException('Fichier image introuvable.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? (string) finfo_file($finfo, $realPath) : '';
        if ($finfo) {
            finfo_close($finfo);
        }

        if (! in_array($mime, self::ALLOWED_MIMES, true)) {
            throw new RuntimeException('Format image non autorisé. Utilisez JPG, PNG ou WebP.');
        }

        $img = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($realPath),
            'image/png' => @imagecreatefrompng($realPath),
            'image/webp' => @imagecreatefromwebp($realPath),
            default => false,
        };

        if (! $img instanceof GdImage) {
            throw new RuntimeException('Impossible de décoder l\'image.');
        }

        $safeCategory = preg_replace('/[^a-z0-9_-]/', '', strtolower($category)) ?: 'general';
        $filename = now()->format('YmdHis').'-'.Str::random(8).'.webp';
        $relativePath = "uploads/{$safeCategory}/{$filename}";

        Storage::disk('public')->makeDirectory("uploads/{$safeCategory}");
        $absPath = Storage::disk('public')->path($relativePath);

        imagepalettetotruecolor($img);
        imagealphablending($img, true);
        imagesavealpha($img, true);
        imagewebp($img, $absPath, 84);
        imagedestroy($img);

        $fileSize = is_file($absPath) ? (int) filesize($absPath) : (int) $file->getSize();

        return Media::create([
            'user_id' => $userId,
            'title' => $title ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'alt_text' => $altText,
            'category' => $safeCategory,
            'file_path' => $relativePath,
            'mime_type' => 'image/webp',
            'file_size' => $fileSize,
        ]);
    }

    public function delete(Media $media): void
    {
        if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();
    }
}
