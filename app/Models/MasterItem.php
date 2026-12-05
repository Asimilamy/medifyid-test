<?php

namespace App\Models;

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

    public function categories()
    {
        return $this->belongsToMany(Category::class);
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
