Ini dia teks **README.md** murni yang siap kamu **Copy-Paste (Ctrl+C, Ctrl+V)** ke dalam file `README.md` di folder project Laravel kamu. Tidak perlu diedit lagi.

```markdown
# 🧺 Sistem Informasi Laundry Express

Aplikasi web berbasis Laravel untuk mengelola pesanan jasa cuci dan setrika. Aplikasi ini memiliki dua peran pengguna: **Admin** (mengelola layanan dan melihat laporan) dan **Kasir** (mencatat transaksi pelanggan). 

Proyek ini dibangun sebagai pemenuhan tugas praktik dengan menerapkan standar pengembangan Laravel (MVC), relasi database, keamanan dasar, dan desain antarmuka responsif.

## ✨ Fitur Utama
- **Autentikasi & Otorisasi:** Login terpisah untuk Admin dan Kasir (menggunakan Laravel Breeze).
- **Quick Login:** Tombol pintas di halaman login untuk masuk sebagai Admin atau Kasir tanpa perlu mengetik email/password.
- **Dashboard Statistik:** Menampilkan ringkasan total transaksi, pesanan diproses, pesanan selesai, dan total pendapatan lunas.
- **CRUD Layanan:** Admin dapat menambah, mengubah, dan menghapus jenis layanan laundry (Reguler, Ekspres, Superkilat, dll).
- **Transaksi Pemesanan:** Kasir dapat mencatat pesanan baru dengan fitur hitung total biaya otomatis (Harga × Berat).
- **Manajemen Status:** Mengubah status pesanan (Antrean, Proses, Selesai) dan status pembayaran (Lunas, Belum Lunas).

## 🛠️ Prasyarat (Requirements)
Sebelum menjalankan proyek ini, pastikan perangkat kamu telah terinstal:
- PHP (minimal versi 8.2)
- Composer
- Node.js & NPM
- MySQL (via XAMPP, Laragon, atau sejenisnya)
- Git (opsional)

## 🚀 Cara Instalasi & Menjalankan

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal (localhost):

**1. Clone atau Extract Project**
Letakkan folder project di dalam direktori server lokal kamu (misal `C:\xampp\htdocs\laundry-abel`).

**2. Install Dependency PHP & Node.js**
Buka terminal di dalam folder project, lalu jalankan:
```bash
composer install
npm install
```

**3. Salin File Environment (.env)**
Duplikat file `.env.example` menjadi `.env`:
```bash
copy .env.example .env
```
*(Jika menggunakan Git Bash atau Mac/Linux, gunakan perintah `cp .env.example .env`)*

**4. Konfigurasi Database**
- Buka phpMyAdmin, buat database baru dengan nama **`db_laundrybel`**.
- Buka file `.env`, cari dan sesuaikan bagian database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_laundrybel
DB_USERNAME=root
DB_PASSWORD=
```

**5. Generate Application Key**
```bash
php artisan key:generate
```

**6. Migrasi Database & Isi Data Awal (Seeder)**
Perintah ini akan membuat tabel dan memasukkan data dummy (Akun Admin, Kasir, Layanan, dan Transaksi contoh):
```bash
php artisan migrate --seed
```
*(Jika database sudah pernah di-migrate dan ingin mereset dari awal, gunakan `php artisan migrate:fresh --seed`)*

**7. Build Aset Frontend**
```bash
npm run build
```

**8. Jalankan Server Lokal**
```bash
php artisan serve
```
Buka browser dan akses: `http://127.0.0.1:8000`

## 🔑 Akun Uji Coba (Login)
Kamu dapat menggunakan tombol pintas di halaman login, atau memasukkan kredensial berikut secara manual:

| Peran (Role) | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `password` |
| **Kasir** | `kasir@gmail.com` | `password` |

## 📁 Struktur Database Utama
- **`users`**: Menyimpan data admin dan kasir (termasuk kolom `role`).
- **`services`**: Menyimpan data master layanan cuci beserta harga dan estimasi waktunya.
- **`orders`**: Menyimpan data header transaksi (Nama, No HP, Total Harga, Status, Pembayaran).
- **`order_details`**: Menyimpan detail rincian pesanan (Terhubung dengan `orders` dan `services`).

## 👨‍💻 Teknologi yang Digunakan
- **Framework:** Laravel 11/12
- **Bahasa:** PHP 8.x, JavaScript (Vanilla)
- **Database:** MySQL
- **CSS Framework:** Tailwind CSS (Bawaan Laravel Breeze)

---
*Dibuat untuk keperluan Ujian Praktik (ASAS) Rekayasa Perangkat Lunak.*
```
