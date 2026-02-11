<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_log';

    protected $fillable = [
        'user_id',
        'aksi',
        'deskripsi',
        'ip_address',
        'user_agent',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log($aksi, $deskripsi, $userId = null): self
    {
        return self::create([
            'user_id' => $userId ?? auth()->id(),
            'aksi' => $aksi,
            'deskripsi' => $deskripsi,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function getAksiBadgeAttribute(): string
    {
        $aksiBadges = [
            'login' => 'badge-info',
            'logout' => 'badge-secondary',
            'create' => 'badge-success',
            'update' => 'badge-warning',
            'delete' => 'badge-danger',
            'approve' => 'badge-success',
            'reject' => 'badge-danger',
            'return' => 'badge-primary',
        ];

        $class = $aksiBadges[$this->aksi] ?? 'badge-secondary';
        return '<span class="badge ' . $class . '">' . ucfirst($this->aksi) . '</span>';
    }
}
