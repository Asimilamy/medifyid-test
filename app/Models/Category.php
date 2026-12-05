<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['kode', 'nama'];

    // Generated column that only backs the unique index on codes.
    protected $hidden = ['kode_aktif'];

    public function items()
    {
        return $this->belongsToMany(MasterItem::class);
    }
}
