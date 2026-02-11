<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Peminjaman;

class LateReturnNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $peminjaman;

    /**
     * Create a new notification instance.
     */
    public function __construct(Peminjaman $peminjaman)
    {
        $this->peminjaman = $peminjaman;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $sarprasName = $this->peminjaman->sarpras->nama ?? 'Barang';
        $dueDate = $this->peminjaman->tgl_kembali_rencana->format('d M Y');
        $kode = $this->peminjaman->kode_peminjaman;

        return (new MailMessage)
                    ->subject('Peringatan Keterlambatan Pengembalian - ' . $kode)
                    ->greeting('Halo ' . $notifiable->name . ',')
                    ->line('Kami informasikan bahwa peminjaman Anda telah melewati batas waktu pengembalian.')
                    ->line('**Detail Peminjaman:**')
                    ->line('Kode: ' . $kode)
                    ->line('Barang: ' . $sarprasName)
                    ->line('Jumlah: ' . $this->peminjaman->jumlah)
                    ->line('Tanggal Kembali Rencana: ' . $dueDate)
                    ->action('Lihat Peminjaman', url('/peminjaman')) // Adjust URL if needed
                    ->line('Mohon segera melakukan pengembalian barang tersebut.')
                    ->line('Terima kasih.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
