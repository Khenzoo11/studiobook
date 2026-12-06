# StudioBook

Sistem Informasi Pemesanan Studio Musik Berbasis Web. Dibangun dengan Laravel 12, MySQL, Laravel Breeze, dan Bootstrap 5.

## Fitur

**User**

- Melihat katalog studio dan mengajukan booking
- Mengedit atau membatalkan booking selama masih Pending
- Upload bukti DP

**Admin**

- Dashboard dan manajemen data studio
- Melihat daftar dan detail booking (filter status, pagination)
- Verifikasi atau tolak bukti DP
- Menyetujui, menolak, dan menyelesaikan booking

## Alur Booking

```
User booking (pending)
  -> User upload bukti DP (payment_status: menunggu_verifikasi)
  -> Admin verifikasi DP (terverifikasi) atau tolak DP (ditolak, user upload ulang)
  -> Admin setujui booking (approved)
  -> Admin selesaikan booking (completed)
```

Status booking: `pending`, `approved`, `rejected`, `completed`, `cancelled`
Status pembayaran: `belum_bayar`, `menunggu_verifikasi`, `terverifikasi`, `ditolak`

Alamat upload bukti DP: `/user/bookings/{id}/payment` (ganti `{id}` dengan id booking).

Aturan: booking hanya bisa disetujui jika masih `pending` dan DP sudah `terverifikasi`. Semua perubahan status memakai `DB::transaction()`, dan user hanya bisa mengakses booking miliknya (ownership check).

## Kebutuhan

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL (XAMPP atau Laragon)

## Instalasi

```bash
git clone https://github.com/Khenzoo11/studiobook.git
cd studiobook
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Buat database kosong `studiobook`, lalu atur `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=studiobook
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000

Catatan Windows: pakai `copy .env.example .env` sebagai pengganti `cp`. Jika `php artisan serve` gagal, gunakan `php artisan serve --no-reload`.

## Akun Testing

Akun dibuat oleh seeder. Email dan password dapat dilihat di `database/seeders/`.

| Role  | Email                 |
| ----- | --------------------- |
| Admin | admin@studiobook.test |
| User  | user1@studiobook.test |

## Struktur Pembagian Tugas

| Anggota | Bagian                                                      |
| ------- | ----------------------------------------------------------- |
| Orang 1 | Backend, database, autentikasi, role middleware             |
| Orang 2 | Admin dashboard, CRUD studio dan kategori                   |
| Orang 3 | User dashboard, katalog, sistem booking                     |
| Orang 4 | Verifikasi booking admin, upload bukti DP, layout Bootstrap |

## Alur Git

- Setiap anggota bekerja di branch sendiri (`orang1` ... `orang4`).
- Ambil update: `git pull origin main`.
- Setelah selesai, buat Pull Request ke `main`.
- Setelah merge: `git pull` lalu `php artisan migrate`.
