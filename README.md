# Lisan Arabi — Sistem Asesmen & Latihan Bahasa Arab

Aplikasi web untuk asesmen dan latihan **Maharah Kalam** (berbicara) dan **Maharah Kitabah** (menulis) berbasis **Laravel 12** + **Filament v3**, dengan database **SQLite** (default) atau MySQL.

## Fitur Utama

### Halaman Publik & Autentikasi
- **Landing page** — hero, statistik soal & siswa, pratinjau fitur Kalam/Kitabah, dan CTA pendaftaran.
- **Registrasi siswa mandiri** (`/register`) — nama, NIS/NIM, kelas, email, dan kata sandi. Akun baru otomatis berperan siswa dan langsung diarahkan ke dasbor.
- **Login split-screen** — ornamen geometris Islami, kartu glassmorphism, dan kutipan motivasi. Siswa diarahkan ke `/dashboard`, staf ke `/admin`.

### Panel Guru/Admin (`/admin`)
- **Bank Soal** — CRUD soal Kalam & Kitabah, teks Arab RTL, terjemahan Indonesia, level, mode, durasi, dan kata kunci otomatis.
- **Hasil Pengerjaan** — filter kelas, jenis maharah, status, dan soal.
- **Halaman Koreksi** — pemutar audio HTML5, transkrip Arab berfont Amiri, indikator kata kunci yang berhasil digunakan, rubrik 3 kriteria (0–100), nilai total otomatis, catatan guru, dan status otomatis menjadi `graded`.
- **Export CSV/Excel** — tombol *Export CSV / Excel* pada tabel hasil pengerjaan.
- **Data Pengguna** — CRUD akun admin, guru, dan siswa beserta NIS/NIM dan kelas.
- **Dashboard** — banner sambutan dengan jumlah tugas menunggu, 4 kartu statistik bersparkline, grafik rata-rata nilai per kelas (Kalam vs Kitabah), dan daftar pengumpulan terbaru dengan aksi **Nilai Sekarang**.

### Halaman Siswa
- **Dasbor** (`/dashboard`) — sapaan Arab sesuai waktu, badge level (Mubtadi/Mutawassit/Mutaqaddim), jumlah soal selesai, rata-rata dan nilai terbaik, kartu **Al-Mufradat Al-Yaumiyah** dengan harakat, arti, contoh, dan pelafalan TTS (`ar-SA`), rekomendasi soal, serta hasil terakhir.
- **Beranda latihan** (`/learn`) — filter maharah dan mode (latihan/ujian).
- **Workspace Kalam** — rekaman mikrofon (`MediaRecorder`), transkrip Arab *real-time* (`Web Speech API`, `ar-SA`), timer ujian, dan unggah otomatis ke `storage/app/public/recordings`.
- **Workspace Kitabah** — textarea Arab RTL, **keyboard Arab virtual** lengkap dengan harakat, penghitung kata, dan deteksi kata kunci langsung.
- **Bantuan mufradat & TTS** — kosakata latihan dapat diputar pelafalannya; tersedia akordeon **Tips & Kriteria Penilaian** di kedua workspace.
- **Riwayat & Rapor** — nilai rubrik, catatan guru, kata kunci, dan pemutaran ulang rekaman.

## Akun Demo

| Peran | Email | Kata Sandi |
|---|---|---|
| Admin/Guru | `admin@arabic.test` | `password` |
| Siswa | `siswa@arabic.test` | `password` |

Seeder menyertakan 3 soal Kalam dan 3 soal Kitabah berharakat, beserta contoh pengumpulan.

## Instalasi (proyek ini)

Prasyarat: PHP 8.2+ (diuji pada PHP 8.5), Composer, Node.js 20+, dan SQLite.

```bash
composer install
cp .env.example .env
php artisan key:generate

# Database SQLite
touch database/database.sqlite

php artisan migrate --seed
php artisan storage:link

npm install
npm run build

php artisan serve
```

Buka `http://localhost:8000` untuk landing page, daftar akun siswa baru, atau masuk dengan akun demo di atas. Panel guru tersedia di `http://localhost:8000/admin`.

### Tema Filament

Panel admin memakai tema kustom Filament v3 (Tailwind v3) yang **terpisah** dari Tailwind v4 aplikasi. Setelah mengubah file di `app/Filament/**`, `resources/views/filament/**`, atau `resources/css/filament/admin/theme.css`, kompilasi ulang temanya:

```bash
npx --yes tailwindcss@3 \
  -i ./resources/css/filament/admin/theme.css \
  -o ./public/css/filament/admin/theme.css \
  --config ./resources/css/filament/admin/tailwind.config.js \
  --minify
```

Lalu bangun aset aplikasi:

```bash
npm run build
```

Untuk mereset data:

```bash
php artisan migrate:fresh --seed
```

## Instalasi dari Nol

```bash
composer create-project laravel/laravel:^12.0 bahasa-arab
cd bahasa-arab

composer require filament/filament:^3.3
php artisan filament:install --panels

cp .env.example .env
php artisan key:generate
touch database/database.sqlite

# Pastikan .env berisi:
# DB_CONNECTION=sqlite

php artisan migrate --seed
php artisan storage:link

npm install
npm run build
php artisan serve
```

Jika memakai MySQL, ubah `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lisan_arabi
DB_USERNAME=root
DB_PASSWORD=
```

## Catatan Teknis

- **Versi**: Laravel 12.75, Filament 3.3.60, Livewire 3, Tailwind CSS 4.
- **Laravel 11 tidak digunakan** karena seluruh rilis 11.x sudah kena security advisory dan diblokir Composer. Filament v3 terbaru tetap dipertahankan sesuai kebutuhan.
- **Akses mikrofon** memerlukan `localhost` atau HTTPS. Gunakan Chrome/Edge terbaru.
- **Web Speech API** bekerja optimal di Chrome/Edge dan membutuhkan koneksi internet. Bila tidak tersedia, transkrip tetap bisa diisi/diperbaiki manual.
- **Rekaman** disimpan di `storage/app/public/recordings` dan diakses melalui `/storage/...`; `php artisan storage:link` wajib dijalankan.
- **Export** menghasilkan CSV ber-UTF-8 BOM sehingga karakter Arab tampil benar saat dibuka di Excel.
- **Zona waktu** diatur melalui `APP_TIMEZONE` (default `Asia/Jakarta`).

## Pengujian

```bash
php artisan test --compact
```

Mencakup landing page, registrasi siswa, autentikasi & redirect per peran, akses dasbor siswa, akses workspace, pengiriman jawaban, pencocokan kata kunci (mengabaikan harakat), penilaian rubrik, export CSV, dan pembatasan akses panel admin.
