<?php

namespace App\Models;

use App\Enums\KategoriProduk;
use App\Traits\FlushesPublicCache;
use App\Traits\HasUniqueSlug;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produk extends Model
{
    use FlushesPublicCache, HasFactory, HasUniqueSlug, HasUuids, LogsModelActivity, SoftDeletes;

    public const PUBLIC_CACHE_GROUPS = ['produk', 'beranda'];

    protected $table = 'produk';

    protected $fillable = ['kategori', 'nama', 'slug', 'deskripsi', 'harga', 'harga_coret', 'satuan', 'nama_usaha', 'pemilik', 'whatsapp', 'alamat', 'is_tersedia', 'is_published'];

    /** @var list<string> */
    protected array $activityLogExcept = ['deskripsi'];

    protected function casts(): array
    {
        return [
            'kategori' => KategoriProduk::class,
            'harga' => 'integer',
            'harga_coret' => 'integer',
            'is_tersedia' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<Produk> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    // tautan wa dengan pesan awal berisi nama produk
    public function whatsappUrl(): string
    {
        $nomor = preg_replace('/^0/', '62', preg_replace('/\D+/', '', $this->whatsapp));

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode("Halo {$this->nama_usaha}, saya tertarik dengan produk {$this->nama}.");
    }
}
