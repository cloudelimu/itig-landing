<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Store an uploaded image in public storage and record it in the media table.
     */
    public function storeUploadedImage(
        UploadedFile $file,
        string $category = 'general',
        ?string $title = null,
        ?string $altText = null,
        ?int $userId = null
    ): Media {
        $safeCategory = preg_replace('/[^a-z0-9_-]/', '', strtolower($category)) ?: 'general';
        $filename = now()->format('YmdHis') . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("uploads/{$safeCategory}", $filename, 'public');

        return Media::create([
            'user_id' => $userId,
            'title' => $title ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'alt_text' => $altText,
            'category' => $safeCategory,
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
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
