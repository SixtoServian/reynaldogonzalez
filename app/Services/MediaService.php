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
    public function storeImage(
        UploadedFile $file,
        string $directory,
        string $altText = '',
        ?int $uploadedBy = null,
        ?int $maxDimension = null,
    ): Media {
        if (! $file->isValid()) {
            throw new RuntimeException('El archivo no es válido.');
        }

        $source = $this->readImage($file);

        if (! $source) {
            throw new RuntimeException('No se pudo leer la imagen.');
        }

        $source = $this->orient($source, $file);

        $width = imagesx($source);
        $height = imagesy($source);
        $limit = $maxDimension ?? 2000;
        $scale = min(1, $limit / max($width, $height));

        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);
        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height,
        );

        $contents = $this->encodeWebp($canvas);

        imagedestroy($canvas);
        imagedestroy($source);

        $path = 'media/'.$directory.'/'.Str::uuid().'.webp';

        if (! Storage::disk('public')->put($path, $contents)) {
            throw new RuntimeException('No se pudo guardar la imagen.');
        }

        return Media::query()->create([
            'disk' => 'public',
            'path' => $path,
            'original_name' => $this->safeOriginalName($file),
            'mime' => 'image/webp',
            'size' => strlen($contents),
            'width' => $targetWidth,
            'height' => $targetHeight,
            'alt_text' => Str::limit($altText, 255, ''),
            'uploaded_by' => $uploadedBy,
        ]);
    }

    public function storePdf(
        UploadedFile $file,
        string $directory,
        ?int $uploadedBy = null,
    ): Media {
        if (! $file->isValid()) {
            throw new RuntimeException('El archivo no es válido.');
        }

        $path = 'media/'.$directory.'/'.Str::uuid().'.pdf';

        if (! Storage::disk('public')->put($path, file_get_contents($file->getRealPath()))) {
            throw new RuntimeException('No se pudo guardar el PDF.');
        }

        return Media::query()->create([
            'disk' => 'public',
            'path' => $path,
            'original_name' => $this->safeOriginalName($file),
            'mime' => 'application/pdf',
            'size' => $file->getSize(),
            'width' => null,
            'height' => null,
            'alt_text' => null,
            'uploaded_by' => $uploadedBy,
        ]);
    }

    private function readImage(UploadedFile $file): GdImage|false
    {
        return match ($file->getMimeType()) {
            'image/jpeg' => imagecreatefromjpeg($file->getRealPath()),
            'image/png' => imagecreatefrompng($file->getRealPath()),
            'image/webp' => imagecreatefromwebp($file->getRealPath()),
            default => false,
        };
    }

    private function orient(GdImage $image, UploadedFile $file): GdImage
    {
        if ($file->getMimeType() !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($file->getRealPath());
        $orientation = (int) ($exif['Orientation'] ?? 1);

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        return $rotated ?: $image;
    }

    private function encodeWebp(GdImage $image): string
    {
        $temporaryPath = tempnam(sys_get_temp_dir(), 'campus-media-');

        if ($temporaryPath === false) {
            throw new RuntimeException('No se pudo preparar la imagen.');
        }

        try {
            if (! imagewebp($image, $temporaryPath, (int) config('media.webp_quality', 82))) {
                throw new RuntimeException('No se pudo optimizar la imagen.');
            }

            return (string) file_get_contents($temporaryPath);
        } finally {
            @unlink($temporaryPath);
        }
    }

    private function safeOriginalName(UploadedFile $file): string
    {
        $name = preg_replace('/[^A-Za-z0-9._-]+/', '_', basename($file->getClientOriginalName())) ?? 'archivo';

        return Str::limit($name, 200, '');
    }
}
