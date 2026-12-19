<?php

namespace App\Services;

use App\Models\HeroSlide;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class HeroImageService
{
    public const DESKTOP_WIDTHS = [640, 960, 1440, 1920];

    public const MOBILE_WIDTHS = [640, 960, 1080];

    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    /**
     * Validate real MIME, store original outside public webroot, generate WebP + AVIF variants,
     * enforce < 200 KB on 1440w desktop WebP, and compute dominant color.
     *
     * @return array{
     *     main_path: string,
     *     original_path: string,
     *     variants: array<int, array{webp: string, avif: ?string, w: int, h: int}>,
     *     dominant_color: string
     * }
     */
    public function processUpload(UploadedFile $file, string $device = 'desktop', ?string $slideFolder = null): array
    {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            throw new RuntimeException('Fichier image introuvable.');
        }

        $mime = $this->detectRealMime($realPath);
        if (! in_array($mime, self::ALLOWED_MIMES, true)) {
            throw new RuntimeException('Format image non autorisé. Utilisez JPG, PNG ou WebP.');
        }

        $source = $this->createGdImage($realPath, $mime);
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);

        if ($sourceWidth < 1 || $sourceHeight < 1) {
            imagedestroy($source);
            throw new RuntimeException('Dimensions de l\'image invalides.');
        }

        $folder = $slideFolder ?: (now()->format('YmdHis').'-'.Str::random(10));
        $uuid = Str::uuid()->toString();

        // Store re-encoded original outside public webroot
        $originalPath = "hero/originals/{$folder}-{$device}-{$uuid}.webp";
        Storage::disk('local')->makeDirectory('hero/originals');
        $originalFullPath = Storage::disk('local')->path($originalPath);
        imagepalettetotruecolor($source);
        imagealphablending($source, true);
        imagesavealpha($source, true);
        imagewebp($source, $originalFullPath, 90);

        $dominantColor = $this->extractDominantColor($source);
        $widths = $device === 'mobile' ? self::MOBILE_WIDTHS : self::DESKTOP_WIDTHS;

        $publicBase = "hero/{$folder}/{$device}";
        Storage::disk('public')->makeDirectory($publicBase);

        $variants = [];
        foreach ($widths as $targetWidth) {
            $w = min($targetWidth, $sourceWidth);
            $h = (int) max(1, round($sourceHeight * ($w / $sourceWidth)));

            $resized = $this->resample($source, $sourceWidth, $sourceHeight, $w, $h);

            $webpRel = "{$publicBase}/{$uuid}-{$targetWidth}w.webp";
            $webpAbs = Storage::disk('public')->path($webpRel);
            $this->saveWebpWithBudget($resized, $webpAbs, $targetWidth === 1440 ? 200 * 1024 : null);

            $avifRel = null;
            if (function_exists('imageavif')) {
                $candidateAvifRel = "{$publicBase}/{$uuid}-{$targetWidth}w.avif";
                $candidateAvifAbs = Storage::disk('public')->path($candidateAvifRel);
                if (@imageavif($resized, $candidateAvifAbs, 68) && is_file($candidateAvifAbs) && filesize($candidateAvifAbs) > 0) {
                    $avifRel = $candidateAvifRel;
                }
            }

            imagedestroy($resized);

            $variants[$targetWidth] = [
                'webp' => $webpRel,
                'avif' => $avifRel,
                'w' => $w,
                'h' => $h,
            ];
        }

        imagedestroy($source);

        $defaultWidth = $device === 'mobile' ? 1080 : 1440;
        $mainPath = $variants[$defaultWidth]['webp'] ?? ($variants[array_key_last($variants)]['webp'] ?? '');

        return [
            'main_path' => $mainPath,
            'original_path' => $originalPath,
            'variants' => $variants,
            'dominant_color' => $dominantColor,
        ];
    }

    /**
     * Process an already-created GD canvas (used by seeder to build initial slides).
     *
     * @return array{
     *     main_path: string,
     *     variants: array<int, array{webp: string, avif: ?string, w: int, h: int}>,
     *     dominant_color: string
     * }
     */
    public function processGdCanvas(GdImage $source, string $device, string $folder): array
    {
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $uuid = Str::uuid()->toString();

        Storage::disk('local')->makeDirectory('hero/originals');
        $originalAbs = Storage::disk('local')->path("hero/originals/{$folder}-{$device}-{$uuid}.webp");
        imagewebp($source, $originalAbs, 90);

        $dominantColor = $this->extractDominantColor($source);
        $widths = $device === 'mobile' ? self::MOBILE_WIDTHS : self::DESKTOP_WIDTHS;

        $publicBase = "hero/{$folder}/{$device}";
        Storage::disk('public')->makeDirectory($publicBase);

        $variants = [];
        foreach ($widths as $targetWidth) {
            $w = min($targetWidth, $sourceWidth);
            $h = (int) max(1, round($sourceHeight * ($w / $sourceWidth)));
            $resized = $this->resample($source, $sourceWidth, $sourceHeight, $w, $h);

            $webpRel = "{$publicBase}/{$uuid}-{$targetWidth}w.webp";
            $webpAbs = Storage::disk('public')->path($webpRel);
            $this->saveWebpWithBudget($resized, $webpAbs, $targetWidth === 1440 ? 200 * 1024 : null);

            $avifRel = null;
            if (function_exists('imageavif')) {
                $candidateAvifRel = "{$publicBase}/{$uuid}-{$targetWidth}w.avif";
                $candidateAvifAbs = Storage::disk('public')->path($candidateAvifRel);
                if (@imageavif($resized, $candidateAvifAbs, 68) && is_file($candidateAvifAbs) && filesize($candidateAvifAbs) > 0) {
                    $avifRel = $candidateAvifRel;
                }
            }

            imagedestroy($resized);

            $variants[$targetWidth] = [
                'webp' => $webpRel,
                'avif' => $avifRel,
                'w' => $w,
                'h' => $h,
            ];
        }

        $defaultWidth = $device === 'mobile' ? 1080 : 1440;
        $mainPath = $variants[$defaultWidth]['webp'] ?? '';

        return [
            'main_path' => $mainPath,
            'variants' => $variants,
            'dominant_color' => $dominantColor,
        ];
    }

    public function deleteDeviceAssets(?array $variants, ?string $mainPath = null): void
    {
        if (is_array($variants)) {
            foreach ($variants as $entry) {
                if (! empty($entry['webp'])) {
                    Storage::disk('public')->delete((string) $entry['webp']);
                }
                if (! empty($entry['avif'])) {
                    Storage::disk('public')->delete((string) $entry['avif']);
                }
            }
        }

        if ($mainPath && Storage::disk('public')->exists($mainPath)) {
            Storage::disk('public')->delete($mainPath);
        }
    }

    public function deleteSlideAssets(HeroSlide $slide): void
    {
        $this->deleteDeviceAssets($slide->image_desktop_variants, $slide->image_desktop);
        $this->deleteDeviceAssets($slide->image_mobile_variants, $slide->image_mobile);
    }

    private function detectRealMime(string $path): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? (string) finfo_file($finfo, $path) : '';
        if ($finfo) {
            finfo_close($finfo);
        }

        return $mime;
    }

    private function createGdImage(string $path, string $mime): GdImage
    {
        $img = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),
            default => false,
        };

        if (! $img instanceof GdImage) {
            throw new RuntimeException('Impossible de décoder l\'image envoyée.');
        }

        return $img;
    }

    private function resample(GdImage $source, int $srcW, int $srcH, int $dstW, int $dstH): GdImage
    {
        $dst = imagecreatetruecolor($dstW, $dstH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $source, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        return $dst;
    }

    private function saveWebpWithBudget(GdImage $image, string $targetPath, ?int $maxBytes = null): void
    {
        $quality = 82;
        imagewebp($image, $targetPath, $quality);

        if ($maxBytes === null) {
            return;
        }

        while (is_file($targetPath) && filesize($targetPath) > $maxBytes && $quality > 52) {
            $quality -= 6;
            imagewebp($image, $targetPath, $quality);
        }
    }

    private function extractDominantColor(GdImage $source): string
    {
        $tiny = imagecreatetruecolor(1, 1);
        imagecopyresampled($tiny, $source, 0, 0, 0, 0, 1, 1, imagesx($source), imagesy($source));
        $rgb = imagecolorat($tiny, 0, 0);
        imagedestroy($tiny);

        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
}
