# 📘 Sistem Absensi Siswa Berbasis Web

Aplikasi absensi siswa berbasis web yang dibangun menggunakan **CodeIgniter 4** untuk mencatat, memantau, dan mengelola kehadiran secara efisien. Dilengkapi fitur manajemen siswa, absensi harian, pengajuan surat izin, pembagian hak akses (petugas, wali kelas, kepala sekolah, dan orang tua), serta notifikasi WhatsApp otomatis dengan antarmuka yang responsif.

---

## 🚀 Fitur Utama

- **Manajemen Siswa & Kelas** — Tambah, ubah, dan hapus data siswa lengkap dengan filter kelas dan jurusan.
- **Absensi Harian** — Pencatatan status kehadiran (**Hadir**, **Izin**, **Sakit**, **Alfa**) melalui modal interaktif.
- **Surat Perizinan** — Pengajuan, persetujuan, dan penolakan surat izin secara online.
- **Manajemen Akun & Role** — Pembagian hak akses untuk Petugas, Wali Kelas, Kepala Sekolah, dan Orang Tua.
- **Notifikasi WhatsApp Otomatis** — Pengiriman pesan otomatis kepada orang tua saat siswa tidak hadir tanpa keterangan.

---

## ⚙️ Teknologi

| Komponen | Teknologi |
| :--- | :--- |
| **Framework** | CodeIgniter 4 |
| **Database** | MySQL |
| **Frontend** | HTML, CSS, Bootstrap, JavaScript (AJAX & jQuery) |
| **Autentikasi** | CodeIgniter Shield / Custom Auth |
| **Integrasi API** | WhatsApp Gateway |

---

## 🧩 Struktur Folder

    ├── app/
    │   ├── Controllers/
    │   ├── Models/
    │   └── Views/
    ├── public/
    │   ├── assets/
    │   └── uploads/
    │       └── surat/
    └── sql/
        └── absen.sql

---

## 📚 Cara Instalasi & Menjalankan

### 1. Persiapan Lingkungan
Pastikan perangkat sudah terinstal:
- **Web Server Lokal** (XAMPP / Laragon)
- **PHP 8.1+** (pastikan ekstensi `intl`, `mbstring`, dan `zip` sudah aktif di `php.ini`)
- **MySQL / MariaDB**
- **Composer**

### 2. Clone atau Download Repository
Salin proyek dari GitHub dan masuk ke direktori kerja:

    git clone https://github.com/Dulz12/absensi-siswa.git
    cd absensi-siswa

*(Atau unduh dalam format ZIP dari halaman repositori ini, ekstrak ke folder `htdocs`, lalu buka terminal di dalam folder proyek).*

### 3. Instal Dependensi
Pasang seluruh dependensi CodeIgniter 4 menggunakan Composer:

    composer install

### 4. Konfigurasi Environment (`.env`)
1. Salin berkas template `env` menjadi `.env` di folder utama proyek:

       cp env .env

   *(Pengguna Windows juga bisa menyalin file `env` secara manual lalu mengubah namanya menjadi `.env`).*

2. Buka berkas `.env` dan sesuaikan pengaturan lokal Anda:
   - Aktifkan mode pengembangan:
     ```env
     CI_ENVIRONMENT = development
     ```
   - Atur URL dasar aplikasi:
     ```env
     app.baseURL = 'http://localhost:8080/'
     ```
   - Sesuaikan pengaturan koneksi database:
     ```env
     database.default.hostname = localhost
     database.default.database = absen
     database.default.username = root
     database.default.password =
     database.default.DBDriver = MySQLi
     ```
   - Isi token / API Key WhatsApp Gateway *(opsional, jika menggunakan fitur notifikasi WA)*.

### 5. Buat dan Import Database
1. Jalankan layanan **Apache** dan **MySQL** di XAMPP/Laragon.
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau terminal MySQL.
3. Buat database baru dengan nama `absen`:

       CREATE DATABASE absen;

4. Pilih database `absen`, lalu **Import** berkas SQL dari folder `sql/absen.sql`.

### 6. Jalankan Server Lokal
Jalankan server pengembangan bawaan CodeIgniter 4:

    php spark serve

Buka browser dan akses aplikasi di `http://localhost:8080`.

### 7. Login ke Sistem
Masuk menggunakan kredensial bawaan *(disarankan segera diubah setelah instalasi)*:
- **Email / Username:** `admin@gmail.com`
- **Password:** `admin123`

### 8. Selesai
Sistem siap digunakan untuk mengelola data siswa, absensi harian, surat perizinan, dan notifikasi WhatsApp langsung dari dashboard.

---

## 🔐 Akun Demo (Username & Password)

| Role | Email / Username | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `admin123` |
| **Wali Kelas** | `walikelas@gmail.com` | `walikelas123` |
| **Kepala Sekolah** | `kepalasekolah@gmail.com` | `kepalasekolah123` |
| **Orang Tua** | `orangtua@gmail.com` | `orangtua123` |
