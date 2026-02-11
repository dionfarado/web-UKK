<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengembalian extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengembalian';

    protected $fillable = [
        'peminjaman_id',
        'tgl_pengembalian',
        'kondisi_alat',
        'deskripsi_kerusakan',
        'foto',
        'catatan_petugas',
        'processed_by',
    ];

    protected $casts = [
        'tgl_pengembalian' => 'date',
    ];

    const KONDISI_BAIK = 'baik';
    const KONDISI_CACAT = 'cacat';
    const KONDISI_RUSAK = 'rusak';
    const KONDISI_HILANG = 'hilang';

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getKondisiBadgeAttribute(): string
    {
        return match($this->kondisi_alat) {
            'baik' => '<span class="badge badge-success">✓ Baik</span>',
            'cacat' => '<span class="badge badge-warning">⚠ Cacat</span>',
            'rusak' => '<span class="badge badge-danger">❌ Rusak</span>',
            'hilang' => '<span class="badge badge-dark">❓ Hilang</span>',
            default => '<span class="badge">Unknown</span>',
        };
    }

    public static function getKondisiOptions(): array
    {
        return [
            self::KONDISI_BAIK => '✓ Baik - Tidak ada kerusakan',
            self::KONDISI_CACAT => '⚠ Cacat - Rusak Ringan',
            self::KONDISI_RUSAK => '❌ Rusak - Rusak Berat',
            self::KONDISI_HILANG => '❓ Hilang - Tidak dikembalikan',
        ];
    }
}
