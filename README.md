# Bengkel Cat Mobil

Aplikasi web reservasi layanan cat mobil berbasis **Laravel** (arsitektur MVC) dan **MySQL**.

## Fitur

**Pelanggan**
- Melihat daftar layanan dan harga
- Reservasi dengan pilihan tanggal dan jam antar mobil
- Konfirmasi pesanan dan tiket reservasi
- Riwayat order, pembatalan order, dan nota PDF

**Admin**
- Dashboard order dan slot bengkel
- Mengubah status order (proses, selesai, batal)
- Menambah, mengubah, dan menghapus layanan

## Aturan Sistem
- Maksimal 3 mobil per hari
- Jam antar: 08.00, 10.00, 13.00, dan 15.00
- Pelanggan hanya bisa membatalkan order yang masih diproses
- Layanan yang sudah pernah dipesan tidak bisa dihapus

## Teknologi
| Komponen | Kegunaan |
|---|---|
| Laravel | Framework aplikasi |
| Laravel Breeze | Login dan pendaftaran |
| MySQL | Database |
| Bootstrap 5 | Tampilan responsif |
| SweetAlert2 | Dialog konfirmasi dan notifikasi |
| DomPDF | Cetak nota PDF |

## Struktur Utama
```
app/Bengkel/BengkelService.php   logika reservasi
app/Http/Controllers/            controller
app/Models/                      User, Layanan, Order
resources/views/                 halaman (Blade)
routes/web.php                   daftar route
public/css/                      file CSS
```

## Database
- `users`: akun admin dan pelanggan
- `layanans`: daftar layanan
- `orders`: data reservasi, terhubung ke `users` dan `layanans`

## Instalasi
1. Nyalakan Laragon, lalu buat database `bengkelCat`.
2. Pasang dependensi:
   ```bash
   composer install
   npm install
   npm run build
   ```
3. Salin `.env.example` menjadi `.env`, lalu atur:
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=bengkelCat
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Siapkan aplikasi:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000`.

Koneksi internet diperlukan untuk memuat Bootstrap, SweetAlert2, dan font.

## Akun Contoh
| Peran | Email | Password |
|---|---|---|
| Admin | admin@bengkel.test | password123 |
| Pelanggan | user@bengkel.test | password123 |