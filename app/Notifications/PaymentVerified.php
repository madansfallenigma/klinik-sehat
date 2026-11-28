<?php

namespace App\Notifications;

use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentVerified extends Notification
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
            ->subject('Pembayaran Terverifikasi — '.($reservasi?->no_reservasi ?? '-'))
            ->greeting('Halo '.$nama.',')
            ->line('Pembayaran Anda telah diverifikasi oleh admin klinik.')
            ->line('Nomor reservasi: '.($reservasi?->no_reservasi ?? '-'))
            ->line('Nominal: '.$this->pembayaran->nominal_format)
            ->line('Dokter: '.($reservasi?->dokter?->nama_dokter ?? '-'))
            ->line('Jadwal: '.($reservasi?->tanggal_konsultasi_format ?? '-').' pukul '.($reservasi?->jam_konsultasi ?? '-'))
            ->action('Lihat Reservasi', $reservasi
                ? route('pasien.reservasi.show', $reservasi)
                : route('pasien.pembayaran.index'));
    }
}
