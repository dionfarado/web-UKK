<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengaduan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengaduan';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'lokasi',
        'jenis_sarpras',
        'foto',
        'status',
        'prioritas',
    ];

    const STATUS_MENUNGGU = 'menunggu';
    const STATUS_DIPROSES = 'diproses';
    const STATUS_SELESAI = 'selesai';
    const STATUS_DITUTUP = 'ditutup';

    const PRIORITAS_RENDAH = 'rendah';
    const PRIORITAS_SEDANG = 'sedang';
    const PRIORITAS_TINGGI = 'tinggi';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function catatan()
    {
        return $this->hasMany(CatatanPengaduan::class)->orderBy('created_at', 'desc');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'menunggu' => '<span class="badge badge-warning">Menunggu</span>',
            'diproses' => '<span class="badge badge-info">Diproses</span>',
            'selesai' => '<span class="badge badge-success">Selesai</span>',
            'ditutup' => '<span class="badge badge-secondary">Ditutup</span>',
            default => '<span class="badge">Unknown</span>',
        };
    }

    public function getPrioritasBadgeAttribute(): string
    {
        return match($this->prioritas) {
            'rendah' => '<span class="badge badge-light">Rendah</span>',
            'sedang' => '<span class="badge badge-warning">Sedang</span>',
            'tinggi' => '<span class="badge badge-danger">Tinggi</span>',
            default => '<span class="badge">Unknown</span>',
        };
    }

    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DITUTUP => 'Ditutup',
        ];
    }

    public static function getPrioritasOptions(): array
    {
        return [
            self::PRIORITAS_RENDAH => 'Rendah',
            self::PRIORITAS_SEDANG => 'Sedang',
            self::PRIORITAS_TINGGI => 'Tinggi',
        ];
    }
}
