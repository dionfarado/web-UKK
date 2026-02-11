<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'peminjaman';

    protected $fillable = [
        'kode_peminjaman',
        'user_id',
        'sarpras_id',
        'jumlah',
        'tgl_pinjam',
        'tgl_kembali_rencana',
        'tgl_kembali_actual',
        'tujuan',
        'status',
        'approved_by',
        'approved_at',
        'catatan_approval',
    ];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali_rencana' => 'date',
        'tgl_kembali_actual' => 'date',
        'approved_at' => 'datetime',
    ];

    const STATUS_MENUNGGU = 'menunggu';
    const STATUS_DISETUJUI = 'disetujui';
    const STATUS_DITOLAK = 'ditolak';
    const STATUS_DIPINJAM = 'dipinjam';
    const STATUS_DIKEMBALIKAN = 'dikembalikan';
    const STATUS_TERLAMBAT = 'terlambat';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sarpras()
    {
        return $this->belongsTo(Sarpras::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'menunggu' => '<span class="badge badge-warning">Menunggu</span>',
            'disetujui' => '<span class="badge badge-info">Disetujui</span>',
            'ditolak' => '<span class="badge badge-danger">Ditolak</span>',
            'dipinjam' => '<span class="badge badge-primary">Dipinjam</span>',
            'dikembalikan' => '<span class="badge badge-success">Dikembalikan</span>',
            'terlambat' => '<span class="badge badge-danger">Terlambat</span>',
            default => '<span class="badge">Unknown</span>',
        };
    }

    public function isOverdue(): bool
    {
        if ($this->status === self::STATUS_DIKEMBALIKAN) {
            return false;
        }
        return Carbon::now()->gt($this->tgl_kembali_rencana);
    }

    public function getDaysRemainingAttribute(): int
    {
        if ($this->status === self::STATUS_DIKEMBALIKAN) {
            return 0;
        }
        return Carbon::now()->diffInDays($this->tgl_kembali_rencana, false);
    }

    public static function generateKode(): string
    {
        $date = Carbon::now()->format('Ymd');
        $count = self::whereDate('created_at', Carbon::today())->count() + 1;
        return 'PJM-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public static function getAvailableStockForRange($sarprasId, $tglPinjam, $tglKembali, $excludeId = null): int
    {
        $sarpras = Sarpras::find($sarprasId);
        if (!$sarpras) return 0;

        // Baseline TOTAL adalah jumlah on-hand saat ini + peminjaman yang sedang aktif (disetujui/dipinjam)
        // karena peminjaman aktif tersebut sudah mengurangi jumlah_stok di DB.
        $currentlyBorrowed = self::where('sarpras_id', $sarprasId)
            ->whereIn('status', [self::STATUS_DISETUJUI, self::STATUS_DIPINJAM, self::STATUS_TERLAMBAT])
            ->sum('jumlah');

        $totalInventory = $sarpras->jumlah_stok + $currentlyBorrowed;
        
        $startDate = Carbon::parse($tglPinjam);
        $endDate = Carbon::parse($tglKembali);

        // Ambil semua peminjaman yang beririsan dengan rentang ini (termasuk yang menunggu)
        $peminjamanBeririsan = self::where('sarpras_id', $sarprasId)
            ->whereIn('status', [self::STATUS_MENUNGGU, self::STATUS_DISETUJUI, self::STATUS_DIPINJAM, self::STATUS_TERLAMBAT])
            ->where(function ($q) use ($tglPinjam, $tglKembali) {
                $q->whereBetween('tgl_pinjam', [$tglPinjam, $tglKembali])
                  ->orWhereBetween('tgl_kembali_rencana', [$tglPinjam, $tglKembali])
                  ->orWhere(function ($q2) use ($tglPinjam, $tglKembali) {
                      $q2->where('tgl_pinjam', '<=', $tglPinjam)
                         ->where('tgl_kembali_rencana', '>=', $tglKembali);
                  });
            });

        if ($excludeId) {
            $peminjamanBeririsan->where('id', '!=', $excludeId);
        }

        $bookings = $peminjamanBeririsan->get();

        $minAvailable = $totalInventory;

        // Cek sisa stok untuk setiap hari dalam rentang
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $usedOnThisDay = 0;
            foreach ($bookings as $booking) {
                if ($date->between($booking->tgl_pinjam, $booking->tgl_kembali_rencana)) {
                    $usedOnThisDay += $booking->jumlah;
                }
            }
            
            $availableOnThisDay = $totalInventory - $usedOnThisDay;
            if ($availableOnThisDay < $minAvailable) {
                $minAvailable = $availableOnThisDay;
            }
        }

        return max(0, $minAvailable);
    }

    public static function checkDoubleBooking($sarprasId, $tglPinjam, $tglKembali, $requestedJumlah = 1, $excludeId = null): bool
    {
        $available = self::getAvailableStockForRange($sarprasId, $tglPinjam, $tglKembali, $excludeId);
        return $requestedJumlah > $available;
    }
}
