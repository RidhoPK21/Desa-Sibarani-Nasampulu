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

    // lampiran warga (pengaduan, permohonan) berisi data pribadi: disimpan di disk non-publik, diunduh lewat route ber-otorisasi
    public const PRIVATE_DISK = 'local';

    private const ALLOWED_IMAGE_TYPES = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];

    public function storeImage(UploadedFile $file, string $directory, int $maxWidth = 1920, string $disk = self::DISK): string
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
        Storage::disk($disk)->put($path, $binary);

        return $path;
    }

    // ekstensi diambil dari hasil sniff mime (bukan nama dari klien)
    public function storeDocument(UploadedFile $file, string $directory, string $disk = self::DISK): string
    {
        $extension = $file->guessExtension() ?: 'bin';

        return $file->storeAs(trim($directory, '/'), Str::uuid().'.'.$extension, $disk);
    }

    // hapus file lama baru setelah transaksi commit agar tidak kehilangan file kalau db gagal
    public function deleteAfterCommit(?string $path, string $disk = self::DISK): void
    {
        if (! $path) {
            return;
        }
        DB::afterCommit(fn () => Storage::disk($disk)->delete($path));
    }

    public function delete(?string $path, string $disk = self::DISK): void
    {
        if ($path) {
            Storage::disk($disk)->delete($path);
        }
    }

    // gambar di-encode ulang, dokumen disimpan apa adanya; dipakai untuk lampiran warga
    public function storePrivateAttachment(UploadedFile $file, string $directory): string
    {
        return str_starts_with((string) $file->getMimeType(), 'image/')
            ? $this->storeImage($file, $directory, 1600, self::PRIVATE_DISK)
            : $this->storeDocument($file, $directory, self::PRIVATE_DISK);
    }

    // metadata lampiran: mime mengikuti file tersimpan (gambar sudah jadi webp/jpg), nama asli disanitasi
    /** @return array{lampiran_path: string, lampiran_name: string, lampiran_mime: string, lampiran_size: int} */
    public function attachmentMeta(UploadedFile $file, string $path): array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'lampiran';
        $mime = match ($ext) {
            'webp' => 'image/webp',
            'jpg', 'jpeg' => 'image/jpeg',
            default => (string) $file->getMimeType(),
        };

        return [
            'lampiran_path' => $path,
            'lampiran_name' => Str::limit($base, 80, '').'.'.$ext,
            'lampiran_mime' => $mime,
            'lampiran_size' => (int) (Storage::disk(self::PRIVATE_DISK)->size($path) ?: $file->getSize()),
        ];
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
