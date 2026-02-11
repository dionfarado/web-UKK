<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriSarpras extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kategori_sarpras';

    protected $fillable = [
        'nama',
        'deskripsi',
        'icon',
    ];

    public function sarpras()
    {
        return $this->hasMany(Sarpras::class, 'kategori_id');
    }

    public function getTotalItemsAttribute(): int
    {
        return $this->sarpras()->count();
    }

    public function getTotalStockAttribute(): int
    {
        return $this->sarpras()->sum('jumlah_stok');
    }
}
