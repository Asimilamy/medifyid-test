<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const SUPPLIERS = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];

    public const JENIS = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];

    public function getHargaJualAttribute(): int
    {
        return (int) round($this->harga_beli + $this->harga_beli * $this->laba / 100);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * Filters shared by the item list and the Excel download. Empty values are ignored.
     */
    public function scopeFilter(Builder $query, array $filters)
    {
        return $query
            ->when(
                filled($filters['kode'] ?? null),
                fn ($q) => $q->where('kode', $filters['kode'])
            )
            ->when(
                filled($filters['nama'] ?? null),
                fn ($q) => $q->where('nama', 'LIKE', '%' . $filters['nama'] . '%')
            )
            ->when(
                filled($filters['hargamin'] ?? null),
                fn ($q) => $q->where('harga_beli', '>=', $filters['hargamin'])
            )
            ->when(
                filled($filters['hargamax'] ?? null),
                fn ($q) => $q->where('harga_beli', '<=', $filters['hargamax'])
            );
    }

    /**
     * The photo is kept on soft delete so the item can be restored,
     * and removed only once the row is permanently deleted.
     */
    protected static function booted()
    {
        static::forceDeleted(function (MasterItem $item) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }
        });
    }
}
