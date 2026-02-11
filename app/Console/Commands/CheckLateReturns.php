<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Peminjaman;
use App\Models\User;
use App\Notifications\LateReturnNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckLateReturns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'peminjaman:check-late';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for overdue loans and notify users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for late returns...');

        // Find loans that are:
        // 1. Not returned yet (dipinjam, disetujui, or already terlambat)
        // 2. Due date < Today
        // 3. Not in status 'menunggu', 'ditolak', 'dikembalikan'
        
        $today = Carbon::today();

        $lateLoans = Peminjaman::whereIn('status', [Peminjaman::STATUS_DIPINJAM, Peminjaman::STATUS_DISETUJUI, Peminjaman::STATUS_TERLAMBAT])
            ->whereDate('tgl_kembali_rencana', '<', $today)
            ->with(['user', 'sarpras'])
            ->get();

        if ($lateLoans->isEmpty()) {
            $this->info('No late returns found.');
            return;
        }

        $count = 0;
        foreach ($lateLoans as $loan) {
            // Update status if not already 'terlambat'
            if ($loan->status !== Peminjaman::STATUS_TERLAMBAT) {
                $loan->status = Peminjaman::STATUS_TERLAMBAT;
                $loan->save();
                $this->info("Updated loan {$loan->kode_peminjaman} status to 'terlambat'.");
            }

            // Send notification
            if ($loan->user) {
                try {
                    $loan->user->notify(new LateReturnNotification($loan));
                    $this->info("Sent notification to {$loan->user->email} for loan {$loan->kode_peminjaman}.");
                    $count++;
                } catch (\Exception $e) {
                    $this->error("Failed to send notification to {$loan->user->email}: " . $e->getMessage());
                    Log::error("LateReturnNotification Error: " . $e->getMessage());
                }
            }
        }

        $this->info("Process completed. Sent {$count} notifications.");
    }
}
