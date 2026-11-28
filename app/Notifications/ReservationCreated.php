<?php

namespace App\Notifications;

use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationCreated extends Notification
{
    public function __construct(public Reservasi $reservasi) {}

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
        $this->reservasi->loadMissing(['dokter', 'jadwal']);

        $nama = $notifiable instanceof User ? $notifiable->nama : 'Pasien';

        return (new MailMessage)
            ->subject('Reservasi Berhasil — '.$this->reservasi->no_reservasi)
            ->greeting('Halo '.$nama.',')
            ->line('Reservasi Anda telah berhasil dibuat.')
            ->line('Nomor reservasi: '.$this->reservasi->no_reservasi)
            ->line('Dokter: '.($this->reservasi->dokter?->nama_dokter ?? '-'))
            ->line('Jadwal: '.$this->reservasi->tanggal_konsultasi_format.' pukul '.$this->reservasi->jam_konsultasi)
            ->line('Nomor antrean: '.$this->reservasi->no_antrean_format)
            ->action('Lihat Reservasi', route('pasien.reservasi.show', $this->reservasi))
            ->line('Silakan selesaikan pembayaran agar reservasi dapat diverifikasi oleh admin klinik.');
    }
}
