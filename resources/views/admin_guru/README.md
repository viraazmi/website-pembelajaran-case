# Website Pembelajaran Berbasis Case

## Deskripsi Proyek

Website Pembelajaran Berbasis Case merupakan media pembelajaran berbasis web yang dikembangkan untuk mendukung proses pembelajaran pada materi Berpikir Komputasional dan Dasar Pemrograman bagi siswa kelas X SMK. Website ini dirancang agar siswa dapat mengakses materi pembelajaran kapan saja dan di mana saja tanpa terbatas oleh jam pembelajaran di kelas.

Sistem menyediakan dua jenis pengguna, yaitu guru dan siswa. Guru dapat mengelola kelas, materi pembelajaran, video pembelajaran, studi kasus, quiz, dan data siswa. Sementara itu, siswa dapat mengakses materi, mengerjakan quiz, melihat progres belajar, serta memantau pencapaian pembelajaran melalui sistem level dan XP yang tersedia pada dashboard.

Website ini dikembangkan sebagai implementasi proyek mata kuliah Web Framework dan diharapkan dapat membantu proses pembelajaran menjadi lebih fleksibel, interaktif, dan mudah diakses.

## Fitur Utama

### Guru

* Login dan autentikasi pengguna
* Dashboard Guru
* Kelola Kelas
* Kelola Materi Pembelajaran
* Kelola Video Pembelajaran
* Kelola Studi Kasus
* Kelola Quiz
* Kelola Data Siswa
* Kelola Profil

### Siswa

* Dashboard Siswa
* Akses Materi Pembelajaran
* Mengerjakan Quiz
* Melihat Statistik Pembelajaran
* Sistem Level dan XP
* Melihat Progress Belajar
* Kelola Profil

## Framework dan Teknologi yang Digunakan

| Teknologi          | Fungsi                        |
| ------------------ | ----------------------------- |
| Laravel 12         | Framework backend             |
| PHP                | Bahasa pemrograman utama      |
| Tailwind CSS       | Framework CSS untuk antarmuka |
| Alpine.js          | Interaktivitas frontend       |
| MySQL              | Database Management System    |
| Laragon            | Local Development Environment |
| Vite               | Build Tool dan Asset Bundler  |
| Visual Studio Code | Code Editor                   |

## Struktur Database

Database yang digunakan bernama:

```text
webpem_case
```

Database digunakan untuk menyimpan data pengguna, materi pembelajaran, quiz, kelas, video pembelajaran, studi kasus, dan data pendukung lainnya.

## Cara Menjalankan Aplikasi

### 1. Persiapan

Pastikan perangkat telah terpasang:

* Laragon
* PHP
* Composer
* Node.js
* MySQL

### 2. Clone Repository

```bash
git clone https://github.com/viraazmi/website-pembelajaran-case.git
```

### 3. Masuk ke Folder Project

```bash
cd website-pembelajaran-case
```

### 4. Install Dependency

```bash
composer install
```

```bash
npm install
```

### 5. Konfigurasi Environment

Salin file environment:

```bash
copy .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`:

```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webpem_case
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Import Database

Import file database:

```text
webpem_case.sql
```

ke MySQL menggunakan phpMyAdmin.

### 7. Menjalankan Aplikasi

Aktifkan Laragon dengan menekan tombol **Start**.

Kemudian jalankan:

```bash
npm run dev
```

### 8. Akses Website

Buka browser dan akses:

```text
http://web_pembelajaran_case.test
```

---

## Repository

Repository proyek dapat diakses melalui:

```text
https://github.com/viraazmi/website-pembelajaran-case
```