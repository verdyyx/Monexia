<p align="center">
  <img src="public/favicon.svg" width="72" height="72" alt="Logo Monexia">
</p>

<h1 align="center">Monexia</h1>

<p align="center">
  <strong>Sistem Informasi Manajemen Keuangan Pribadi</strong><br>
  Membantu mencatat, memantau, dan menganalisis pemasukan, pengeluaran, tabungan, hutang/piutang, serta anggaran bulanan dalam satu antarmuka <em>dark mode</em> modern.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 10">
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.1+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 3.4">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL 8.0">
  <img src="https://img.shields.io/badge/Chart.js-4-FF6384?style=flat-square&logo=chartdotjs&logoColor=white" alt="Chart.js 4">
  <img src="https://img.shields.io/badge/Vite-5-646CFF?style=flat-square&logo=vite&logoColor=white" alt="Vite 5">
</p>

---

## Pembuat

| Keterangan | Detail |
| :--- | :--- |
| **Nama** | Muhammmad Vierdian Aguina |
| **GitHub** | [@verdyyx](https://github.com/verdyyx) |
| **Email** | verdyy02@gmail.com |
| **Repository** | [github.com/verdyyx/Monexia](https://github.com/verdyyx/Monexia) |

---

## Tentang Monexia

**Monexia** adalah aplikasi web manajemen keuangan pribadi berbahasa Indonesia dengan format mata uang Rupiah (`Rp 1.000.000`). Aplikasi ini dirancang dengan pemisahan peran ketat antara **Administrator** dan **Pengguna** sehingga privasi data keuangan setiap pengguna tetap terjaga.

- Pengunjung dapat mendaftar melalui halaman utama; akun baru berstatus **menunggu** hingga disetujui oleh admin.
- Satu halaman login untuk semua peran dengan pengalihan otomatis ke dashboard sesuai *role*.
- **Admin tidak dapat melihat** saldo, dompet, transaksi, tabungan, hutang/piutang, anggaran, maupun laporan keuangan pengguna.

---

## Teknologi yang Dipakai

### Backend
- **PHP** `^8.1`
- **Laravel** `^10.10` (Blade Template, Eloquent ORM, Middleware, Migration, Seeder)
- **MySQL** `8.0` (relasi foreign key, indeks komposit, transaksi database atomik)
- **Barryvdh Laravel DomPDF** `^2.2` (ekspor laporan PDF A4)
- **Maatwebsite Excel** `^3.1` (ekspor laporan Excel `.xlsx`)

### Frontend & UI/UX
- **Tailwind CSS** `^3.4.17` & **PostCSS / Autoprefixer**
- **Vite** `^5.0` & `laravel-vite-plugin`
- **Chart.js** `^4.6.4` (grafik aktivitas harian, tren bulanan, dan donat komposisi pengeluaran)
- **Axios** `^1.6.4`
- **Google Fonts — Poppins**
- **Ikon SVG inline** bergaya minimalis (Lucide-style)

---

## Fitur Utama

### Halaman Publik & Autentikasi
- **Halaman Utama**: hero dengan pratinjau antarmuka, ringkasan fitur, cara kerja 3 langkah, informasi keamanan & privasi, CTA, dan footer.
- **Registrasi**: pendaftar baru otomatis berstatus `pending` dan belum bisa masuk ke dashboard sebelum dikonfirmasi admin.
- **Login Tunggal**: mengarahkan otomatis ke `/admin` atau `/dashboard` sesuai peran, serta menolak login untuk akun berstatus `pending`, `rejected`, atau `inactive`.

### Panel Administrator (`/admin`)
- **Dashboard Admin**: ringkasan jumlah pengguna (`Total`, `Menunggu`, `Aktif`, `Nonaktif/Ditolak`), antrean pendaftar terbaru, aktivitas admin terbaru, dan pengguna terdaftar terbaru.
- **Persetujuan Pendaftar**: lihat tab `Menunggu` & `Ditolak`, cari pendaftar, **Setujui** atau **Tolak** (dengan alasan opsional).
- **Kelola Pengguna**: cari, filter status, lihat detail akun (tanpa data keuangan), edit profil, nonaktifkan/aktifkan kembali, reset password, dan hapus permanen.
- **Log Aktivitas Admin**: mencatat setiap aksi administratif (setujui, tolak, edit, aktif/nonaktifkan, reset password, hapus).
- **Profil & Ganti Password Admin**.

### Dashboard Pengguna (`/dashboard`)
- **Ringkasan Keuangan**: total saldo besar dengan tombol sembunyikan saldo (tersimpan di `localStorage`), pemilih bulan, pemasukan, pengeluaran, total tabungan, sisa hutang aktif, dan banner peringatan anggaran.
- **Multi Dompet & Pindah Dana**: kelola akun `Tunai`, `Bank`, dan `E-Wallet`, tandai dompet utama, pindah dana antar dompet (termasuk biaya admin opsional) secara atomik dengan pembatalan otomatis mengembalikan saldo.
- **Kategori**: kategori bawaan sistem (pemasukan & pengeluaran) serta CRUD kategori buatan sendiri.
- **Transaksi**: tambah, ubah, hapus, cari, dan filter berdasarkan jenis, dompet, kategori, serta rentang tanggal dengan sinkronisasi saldo otomatis.
- **Target Tabungan**: target nominal dan tenggat waktu, progress bar, setoran/penarikan (opsional terhubung dompet), dan status otomatis **Tercapai**.
- **Hutang & Piutang**: pelacakan jatuh tempo (badge `Terlambat` / `Segera Jatuh Tempo`), riwayat cicilan, dan status otomatis **Belum Lunas / Dicicil / Lunas**.
- **Anggaran Bulanan**: batas pengeluaran per kategori dengan ambang peringatan yang dapat diatur, peringatan visual (`Aman`, `Hampir Habis`, `Melewati Batas`), serta fitur **Salin Bulan Lalu**.
- **Analisis Keuangan**: perbandingan antar bulan, rasio sisa dana, grafik tren `3 / 6 / 12` bulan, komposisi pengeluaran per kategori, dan **insight otomatis berbasis aturan**.
- **Laporan & Ekspor**: filter periode, preset cepat (`Bulan Ini`, `Bulan Lalu`, `3 Bulan Terakhir`), pratinjau tabel, serta unduh **PDF** dan **Excel (`.xlsx`)**.
- **Profil & Ganti Password Pengguna**.

---

## Desain & Pengalaman Pengguna

- **Tema Dark Mode**: latar `#0B0A12`, kartu `#12111A`, border halus `#24222F`, aksen lavender `#A99BE8`, hijau `#34D399` (pemasukan), merah `#F87171` (pengeluaran), amber `#FBBF24` (peringatan).
- **Desktop**: sidebar ikon ramping yang bisa di-scroll dengan *floating tooltip*, serta navbar dan sidebar *sticky*.
- **Mobile (HP)**: tanpa tombol hamburger — menggunakan **floating bottom bar bergaya Liquid Glass glossy** dan sheet **Menu Lainnya**, modal scrollable ramah keyboard HP, serta pencegahan auto-zoom input iOS.
- **Animasi**: *morph animation* pada tombol dan ikon, *stagger* mengalir jeda `40ms` antar item, *View Transitions* & *layout animation* halus, serta *lazy scroll reveal* khusus di halaman utama (mendukung `prefers-reduced-motion`).

---

## Keamanan & Integritas Data

- Password di-hash menggunakan **bcrypt** (`Hash::make`).
- Validasi seluruh input dan proteksi **CSRF** di setiap formulir mutasi.
- Middleware `auth`, `active.user`, dan `role` membatasi akses berdasarkan peran dan status akun.
- Isolasi kepemilikan data: setiap pengguna hanya dapat mengakses dan memodifikasi datanya sendiri (`user_id = auth()->id()`).
- Perubahan saldo dompet, transfer, setoran tabungan, dan cicilan hutang/piutang dibungkus dalam `DB::transaction()` dengan `lockForUpdate()`.

---

## Struktur Database

Tabel utama pada database MySQL `monexia`:

- `users` — akun admin & user beserta `role`, `status`, `rejection_reason`, dan riwayat persetujuan
- `wallets` — dompet/akun (`cash`, `bank`, `ewallet`)
- `categories` — kategori bawaan (`is_default = true`) dan buatan pengguna
- `transactions` — catatan pemasukan & pengeluaran
- `wallet_transfers` — riwayat pindah dana antar dompet
- `saving_goals` & `saving_deposits` — target tabungan beserta riwayat setoran/penarikan
- `debts` & `debt_payments` — hutang/piutang beserta riwayat cicilan
- `budgets` — anggaran bulanan per kategori dengan ambang peringatan
- `admin_activity_logs` — log aktivitas administratif (tidak menyimpan data keuangan pengguna)

---

## Cara Instalasi & Menjalankan

### 1. Prasyarat
- PHP `8.1+` (ekstensi `gd`, `mbstring`, `openssl`, `pdo_mysql`, `xml`, `zip`, `intl`)
- Composer
- Node.js & npm
- MySQL `8.0+` (disarankan menggunakan **Laragon**)

### 2. Langkah Instalasi
```bash
# Clone repository
git clone https://github.com/verdyyx/Monexia.git
cd Monexia

# Install dependensi PHP & JavaScript
composer install
npm install

# Salin konfigurasi environment & buat application key
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi Database
Buat database MySQL bernama `monexia`, lalu sesuaikan file `.env`:
```env
APP_NAME=Monexia
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=monexia
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi dan seeder:
```bash
php artisan migrate:fresh --seed
```

### 4. Build Aset & Jalankan Aplikasi
```bash
# Build aset produksi (disarankan agar tidak bergantung pada Vite dev server)
npm run build

# Jalankan server Laravel
php artisan serve
```
Lalu buka **`http://127.0.0.1:8000`** di browser.

> **Tips:** Jika sebelumnya pernah menjalankan `npm run dev`, pastikan menghentikannya atau menghapus file `public/hot` sebelum memakai hasil `npm run build` agar halaman tidak macet mencari server Vite.

---

## Akun Demo (Hasil Seeder)

| Peran | Email | Password | Status |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@monexia.test` | `admin12345` | `active` |
| **User Contoh** | `user@monexia.test` | `user12345` | `active` *(dengan data dummy 3 bulan)* |
| **Pendaftar Dummy** | `siti@monexia.test` | `user12345` | `pending` |
| **Pendaftar Dummy** | `andi@monexia.test` | `user12345` | `pending` |

---

## Lisensi

Proyek ini dibuat untuk tujuan pembelajaran dan pengembangan pribadi menggunakan framework [Laravel](https://laravel.com) berlisensi [MIT](https://opensource.org/licenses/MIT).
