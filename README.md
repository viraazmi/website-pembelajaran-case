# README PROYEK

## Pengembangan Website Sebagai Media Pembelajaran pada Materi Berpikir Komputasional dan Dasar Pemrograman untuk Siswa Kelas X SMK

### Deskripsi Proyek

Website ini merupakan media pembelajaran berbasis web yang dikembangkan untuk mendukung proses pembelajaran pada materi Berpikir Komputasional dan Dasar Pemrograman bagi siswa kelas X SMK. Sistem dirancang agar siswa dapat mengakses materi pembelajaran kapan saja dan di mana saja tanpa terbatas oleh jam pembelajaran di kelas.

Website menyediakan dua jenis pengguna, yaitu guru dan siswa. Guru dapat mengelola kelas, materi pembelajaran, video pembelajaran, studi kasus, quiz, dan data siswa. Sementara itu, siswa dapat mengakses materi, mengerjakan quiz, melihat progres belajar, serta memantau pencapaian pembelajaran melalui sistem level dan XP yang tersedia pada dashboard.

Fitur utama yang tersedia pada sistem antara lain:

* Login dan autentikasi pengguna
* Dashboard Guru
* Dashboard Siswa
* Kelola Kelas
* Kelola Materi Pembelajaran
* Kelola Video Pembelajaran
* Studi Kasus
* Quiz
* Data Siswa
* Statistik Pembelajaran
* Sistem Level dan XP

### Framework dan Teknologi yang Digunakan

Sistem dikembangkan menggunakan beberapa teknologi sebagai berikut:

| Teknologi          | Kegunaan                               |
| ------------------ | -------------------------------------- |
| Laravel 12         | Framework backend                      |
| PHP                | Bahasa pemrograman utama               |
| Tailwind CSS       | Framework CSS untuk tampilan antarmuka |
| Alpine.js          | Interaktivitas frontend                |
| MySQL              | Database Management System             |
| Laragon            | Local development environment          |
| Visual Studio Code | Code editor                            |

### Cara Menjalankan Aplikasi

#### 1. Persiapan

Pastikan perangkat telah terpasang:

* PHP
* Composer
* MySQL
* Laragon
* Visual Studio Code (opsional)

#### 2. Menjalankan Database

* Buka Laragon.
* Aktifkan Apache dan MySQL.
* Buat database dengan nama:

```text
webpem_case
```

#### 3. Konfigurasi Environment

Buka file `.env` kemudian sesuaikan konfigurasi database:

```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webpem_case
DB_USERNAME=root
DB_PASSWORD=
```

#### 4. Install Dependency

Buka terminal pada folder project lalu jalankan:

```bash
composer install
```

#### 5. Generate Application Key

```bash
php artisan key:generate
```

#### 6. Jalankan Migration

```bash
php artisan migrate
```

#### 7. Menjalankan Aplikasi

Jalankan perintah:

```bash
php artisan serve
```

atau melalui Laragon dengan Virtual Host yang telah dikonfigurasi.

#### 8. Akses Website

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

atau

```text
http://web_pembelajaran_case.test
```