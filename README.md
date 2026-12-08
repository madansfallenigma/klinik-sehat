# Klinik Sehat

Aplikasi web reservasi dan pembayaran layanan klinik. Pasien dapat melihat katalog dokter, memesan jadwal praktik, membayar, dan memantau status reservasi. Admin mengelola dokter, jadwal, reservasi, serta memverifikasi pembayaran. Dokter melihat daftar pasien yang sudah terverifikasi pada jadwal konsultasinya.

## Fitur

### Publik
- Beranda klinik dan katalog dokter (filter spesialisasi, detail dokter, jadwal praktik).
- Registrasi akun pasien dan login dengan pembatasan percobaan login (rate limit).
- Lupa password: kirim tautan reset ke email dan buat password baru.

### Pasien
- Dashboard ringkasan reservasi dan jadwal berikutnya.
- Booking dokter: pilih jadwal, isi keluhan, lihat ringkasan, lalu simpan reservasi.
- Tiket reservasi dengan nomor reservasi dan nomor antrean.
- Riwayat reservasi beserta status verifikasi dan status konsultasi.
- Batalkan reservasi atau ubah jadwal sendiri selama pembayaran belum terverifikasi.
- Pembayaran otomatis via Midtrans (Snap: QRIS, virtual account, e-wallet), dengan upload bukti QRIS/transfer bank sebagai cadangan.
- Notifikasi email saat reservasi dibuat, dijadwalkan ulang, pembayaran diverifikasi/ditolak, reservasi dibatalkan, dan konsultasi selesai.
- Edit profil dan ganti password.

### Admin
- Dashboard statistik harian (dokter aktif, pasien, jadwal, reservasi, pembayaran).
- CRUD data dokter beserta akun login dan foto.
- CRUD jadwal praktik dengan validasi bentrok jadwal dan batas kuota.
- Data reservasi: pencarian, filter, detail, verifikasi, dan pembatalan.
- Data pembayaran: filter status/metode, lihat bukti, verifikasi, atau tolak dengan alasan.
- Laporan reservasi: filter tanggal/dokter/status, ringkasan pendapatan terverifikasi, dan export CSV.
- Pembatalan otomatis reservasi yang belum dibayar melewati batas waktu (scheduler).

### Dokter
- Dashboard pasien hari ini, jadwal mendatang, dan ringkasan.
- Daftar jadwal konsultasi (hanya reservasi dengan pembayaran terverifikasi) dan detail pasien.
- Tandai konsultasi sebagai selesai setelah pasien dilayani.

## Teknologi

- PHP 8.3 + Laravel 13
- Blade + Bootstrap 5 (aset prebuilt di `public/vendor`, tanpa build step)
- SQLite (default) atau MySQL/PostgreSQL
- Laravel Scheduler untuk pembatalan otomatis reservasi belum dibayar
- PHPUnit untuk pengujian, Larastan untuk static analysis, Laravel Pint untuk format kode
- GitHub Actions untuk menjalankan Pint, PHPStan, dan test suite

## Kebutuhan

- PHP 8.3+
- Composer
- SQLite (default) atau server database lain

Node.js tidak diperlukan untuk menjalankan aplikasi karena aset frontend sudah tersedia di `public/`.

## Instalasi

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

# Pastikan file SQLite tersedia
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"

php artisan migrate --seed
php artisan storage:link       # agar foto dokter dapat ditampilkan
php artisan serve
```

Jalankan scheduler di terminal terpisah agar reservasi yang belum dibayar otomatis dibatalkan:

```bash
php artisan schedule:work
```

Di production, tambahkan cron `* * * * * php /path/to/artisan schedule:run`.

Atau gunakan script bawaan:

```bash
composer setup
php artisan db:seed
php artisan storage:link
```

Aplikasi berjalan di `http://localhost:8000`.

## Akun Demo

Data demo dibuat oleh `DatabaseSeeder`:

| Peran  | Email                        | Password |
|--------|------------------------------|----------|
| Admin  | `admin@kliniksehat.test`     | `password` |
| Pasien | `pasien@kliniksehat.test`    | `password` |
| Dokter | `dr.andi@kliniksehat.test`   | `password` |

Akun demo lain: `siti@`, `rina@`, `ahmad@`, `maya@`, `dr.sari@`, `dr.budi@`, `drg.dewi@` (domain `kliniksehat.test`).

## Konfigurasi Pembayaran

### Midtrans (gateway otomatis)

Pembayaran otomatis memakai Midtrans Snap. Isi kredensial dari dashboard Midtrans:

```env
MIDTRANS_ENABLED=true
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
```

- Gunakan key **Sandbox** dan `MIDTRANS_IS_PRODUCTION=false` saat pengembangan.
- Untuk produksi, ganti dengan key produksi dan set `MIDTRANS_IS_PRODUCTION=true`.
- Daftarkan URL notifikasi di dashboard Midtrans: `https://<domain-publik>/midtrans/webhook`.
- Saat lokal, gunakan tunnel publik (misalnya ngrok) karena Midtrans tidak dapat mengakses `http://localhost`.
- Token Snap dibuat dari endpoint `POST /pasien/pembayaran/{pembayaran}/midtrans/token`; status pembayaran diperbarui otomatis oleh webhook `/midtrans/webhook`.
- Jika nominal notifikasi tidak sesuai dengan tagihan, pembayaran ditandai **Menunggu Verifikasi** agar ditinjau admin.

### Pembayaran manual (cadangan)

Data QRIS dan rekening bank diatur melalui `.env`:

```env
PAYMENT_QRIS_IMAGE=
PAYMENT_QRIS_MERCHANT_NAME="Klinik Sehat"
PAYMENT_BANK_NAME=
PAYMENT_BANK_ACCOUNT_NUMBER=
PAYMENT_BANK_ACCOUNT_NAME=
PAYMENT_EXPIRY_HOURS=24
```

Jika `PAYMENT_QRIS_IMAGE` kosong, aplikasi memakai gambar placeholder di `public/assets/img/qris-placeholder.svg`. Pasien tetap dapat membayar manual melalui QRIS/transfer bank, mengunggah bukti, lalu admin memverifikasi.

`PAYMENT_EXPIRY_HOURS` menentukan batas waktu (jam) sebelum reservasi yang belum dibayar dibatalkan otomatis oleh command `reservations:expire-unpaid`. Reservasi dengan bukti pembayaran yang sudah diunggah tidak ikut dibatalkan.

## Konfigurasi Email

Notifikasi dan tautan reset password dikirim melalui mailer Laravel. Secara default `.env.example` memakai `MAIL_MAILER=log`, sehingga email ditulis ke `storage/logs/laravel.log`. Untuk pengiriman nyata, atur SMTP:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="no-reply@kliniksehat.test"
```

## Pengujian dan Kualitas Kode

```bash
php artisan test              # test suite
vendor/bin/pint --test        # cek format kode
vendor/bin/phpstan analyse    # static analysis (Larastan level 5)
```

Test menggunakan SQLite in-memory (lihat `phpunit.xml`), sehingga tidak mengubah database lokal. Workflow CI di `.github/workflows/tests.yml` menjalankan ketiga pemeriksaan tersebut pada setiap push ke `main` dan pull request.

## Struktur Singkat

```
app/
├── Console/Commands/   # Command reservasi:expire-unpaid
├── Http/Controllers/   # Admin, Dokter, Pasien, Auth, publik
├── Http/Requests/      # Validasi form
├── Http/Middleware/    # Middleware role
├── Models/             # User, Pasien, Dokter, JadwalPraktik, Reservasi, Pembayaran
├── Notifications/      # Notifikasi email reservasi, pembayaran, & konsultasi
├── Policies/           # Otorisasi reservasi & pembayaran
└── Services/           # ReservationService, PaymentProofService, NotificationService

database/
├── migrations/
├── factories/
└── seeders/

resources/views/
├── admin/  dokter/  pasien/  public/  auth/
├── layouts/  partials/
```

## Catatan

- Zona waktu default `Asia/Jakarta` dan locale `id` sudah diatur di `.env.example`.
- `public/storage` tidak ikut ke repository; jalankan `php artisan storage:link` setelah clone agar foto dokter tampil.
- File `database/database.sqlite` diabaikan Git, jadi jalankan migrasi dan seeder pada environment baru.
- Command `php artisan reservations:expire-unpaid` dapat dijalankan manual; opsi `--hours=12` menimpa batas waktu dari konfigurasi.
- Notifikasi dikirim secara sinkron (bukan queue) agar langsung berjalan tanpa worker tambahan.
- Tidak ada Vite/Tailwind atau build step frontend; Bootstrap dan tema sudah tersedia di `public/`.
