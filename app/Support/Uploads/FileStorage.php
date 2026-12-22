<?php

namespace App\Support\Uploads;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

// simpan upload dengan nama acak; gambar di-encode ulang via GD untuk membuang metadata/payload tersisip (polyglot)
class FileStorage
{
    private const DISK = 'public';

    private const ALLOWED_IMAGE_TYPES = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];

    public function storeImage(UploadedFile $file, string $directory, int $maxWidth = 1920): string
    {
        $info = @getimagesize($file->getRealPath());
        if ($info === false || ! in_array($info[2], self::ALLOWED_IMAGE_TYPES, true)) {
            throw new RuntimeException('File bukan gambar yang valid.');
        }

        $source = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($file->getRealPath()),
            IMAGETYPE_PNG => @imagecreatefrompng($file->getRealPath()),
            IMAGETYPE_WEBP => @imagecreatefromwebp($file->getRealPath()),
        };
        if ($source === false) {
            throw new RuntimeException('Gambar tidak bisa diproses.');
        }

        $image = $this->resize($source, $maxWidth);
        $useWebp = function_exists('imagewebp');

        ob_start();
        $useWebp ? imagewebp($image, null, 82) : imagejpeg($image, null, 85);
        $binary = (string) ob_get_clean();
        imagedestroy($image);

        $path = trim($directory, '/').'/'.Str::uuid().($useWebp ? '.webp' : '.jpg');
        Storage::disk(self::DISK)->put($path, $binary);

        return $path;
    }

    // ekstensi diambil dari hasil sniff mime (bukan nama dari klien)
    public function storeDocument(UploadedFile $file, string $directory): string
    {
        $extension = $file->guessExtension() ?: 'bin';

        return $file->storeAs(trim($directory, '/'), Str::uuid().'.'.$extension, self::DISK);
    }

    // hapus file lama baru setelah transaksi commit agar tidak kehilangan file kalau db gagal
    public function deleteAfterCommit(?string $path): void
    {
        if (! $path) {
            return;
        }
        DB::afterCommit(fn () => Storage::disk(self::DISK)->delete($path));
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        return $path ? Storage::disk(self::DISK)->url($path) : null;
    }

    /** @param \GdImage $source */
    private function resize($source, int $maxWidth)
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $newWidth = min($width, $maxWidth);
        $newHeight = (int) round($height * $newWidth / $width);

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($source);

        return $canvas;
    }
}
