<?php

namespace App\Notifications;

use App\Models\JadwalPraktik;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationRescheduled extends Notification
{
    public function __construct(public Reservasi $reservasi, public ?JadwalPraktik $jadwalLama = null) {}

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

        $mail = (new MailMessage)
            ->subject('Jadwal Konsultasi Diubah — '.$this->reservasi->no_reservasi)
            ->greeting('Halo '.$nama.',')
            ->line('Jadwal konsultasi Anda telah berhasil diubah.')
            ->line('Nomor reservasi: '.$this->reservasi->no_reservasi)
            ->line('Dokter: '.($this->reservasi->dokter?->nama_dokter ?? '-'));

        if ($this->jadwalLama) {
            $mail->line('Jadwal lama: '.$this->jadwalLama->tanggal_format.' pukul '.$this->jadwalLama->jam_format);
        }

        return $mail
            ->line('Jadwal baru: '.$this->reservasi->tanggal_konsultasi_format.' pukul '.$this->reservasi->jam_konsultasi)
            ->line('Nomor antrean baru: '.$this->reservasi->no_antrean_format)
            ->action('Lihat Reservasi', route('pasien.reservasi.show', $this->reservasi));
    }
}
