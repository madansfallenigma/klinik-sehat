<?php

namespace App\Notifications;

use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentRejected extends Notification
{
    public function __construct(public Pembayaran $pembayaran) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->pembayaran->loadMissing(['reservasi.dokter', 'reservasi.jadwal']);

        $reservasi = $this->pembayaran->reservasi;
        $nama = $notifiable instanceof User ? $notifiable->nama : 'Pasien';

        return (new MailMessage)
            ->subject('Pembayaran Ditolak — '.($reservasi?->no_reservasi ?? '-'))
            ->greeting('Halo '.$nama.',')
            ->line('Pembayaran Anda ditolak oleh admin klinik.')
            ->line('Nomor reservasi: '.($reservasi?->no_reservasi ?? '-'))
            ->line('Alasan penolakan: '.($this->pembayaran->alasan_penolakan ?? '-'))
            ->line('Silakan unggah ulang bukti pembayaran yang sesuai agar reservasi dapat diverifikasi.')
            ->action('Unggah Ulang Bukti', $reservasi
                ? route('pasien.pembayaran.show', $reservasi)
                : route('pasien.pembayaran.index'));
    }
}
