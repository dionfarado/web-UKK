<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sarpras extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sarpras';

    protected $fillable = [
        'kode',
        'nama',
        'kategori_id',
        'lokasi',
        'jumlah_stok',
        'kondisi',
        'deskripsi',
        'foto',
        'tanggal_perolehan',
        'nilai_perolehan',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'nilai_perolehan' => 'decimal:2',
    ];

    const KONDISI_BAIK = 'baik';
    const KONDISI_CACAT = 'cacat'; // Rusak Ringan
    const KONDISI_RUSAK = 'rusak'; // Rusak Berat
    const KONDISI_BUTUH_MAINTENANCE = 'butuh_maintenance';

    public function kategori()
    {
        return $this->belongsTo(KategoriSarpras::class, 'kategori_id');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function getKondisiBadgeAttribute(): string
    {
        return match($this->kondisi) {
            'baik' => '<span class="badge badge-success">✓ Baik</span>',
            'cacat' => '<span class="badge badge-warning">⚠ Cacat</span>',
            'rusak' => '<span class="badge badge-danger">❌ Rusak</span>',
            'butuh_maintenance' => '<span class="badge badge-info">🛠 Butuh Maintenance</span>',
            default => '<span class="badge">Unknown</span>',
        };
    }

    public function isAvailable(): bool
    {
        return $this->jumlah_stok > 0 && !in_array($this->kondisi, [self::KONDISI_RUSAK]);
    }

    public function getAvailableStockAttribute(): int
    {
        $borrowed = $this->peminjaman()
            ->whereIn('status', ['disetujui', 'dipinjam'])
            ->sum('jumlah');
        
        return max(0, $this->jumlah_stok - $borrowed);
    }

    public static function generateKode($kategoriId): string
    {
        $kategori = KategoriSarpras::find($kategoriId);
        $prefix = strtoupper(substr($kategori->nama ?? 'SAR', 0, 3));
        $count = self::where('kategori_id', $kategoriId)->count() + 1;
        return $prefix . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
