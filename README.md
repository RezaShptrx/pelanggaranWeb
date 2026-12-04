<div align="center">

  <img src="img/logosmk12.png" alt="Logo SMKN 12 Jakarta" width="110" height="110">

  # SKORKITA — SMKN 12 JAKARTA
  ### Sistem Monitoring Kedisiplinan Terpadu & Apresiasi Prestasi Siswa

  <p align="center">
    Aplikasi web terpadu untuk pencatatan, pemantauan poin kedisiplinan, rekap surat pemanggilan orang tua, serta penghargaan prestasi siswa secara objektif, transparan, dan terstruktur.
  </p>

  <p align="center">
    <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.x">
    <img src="https://img.shields.io/badge/MySQL-5.7%20%2F%208.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
    <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
    <img src="https://img.shields.io/badge/Security-OWASP_Top_10_Hardened-success?style=for-the-badge&logo=shield" alt="Security Hardened">
    <img src="https://img.shields.io/badge/License-MIT-blue?style=for-the-badge" alt="License MIT">
  </p>

</div>

---

## 📋 Daftar Isi
1. [Tentang Proyek](#-tentang-proyek)
2. [Fitur Unggulan](#-fitur-unggulan)
3. [Matriks Hak Akses (RBAC)](#-matriks-hak-akses-rbac)
4. [Penguatan Keamanan (Security Hardening)](#-penguatan-keamanan-security-hardening)
5. [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
6. [Struktur Direktori](#-struktur-direktori)
7. [Panduan Instalasi & Penggunaan](#-panduan-instalasi--penggunaan)
8. [Akun Pengujian (Testing Accounts)](#-akun-pengujian-testing-accounts)
9. [Kontribusi & Lisensi](#-kontribusi--lisensi)

---

## 💡 Tentang Proyek

**SKORKITA** dikembangkan untuk mendigitalkan pembinaan tata tertib di lingkungan **SMK Negeri 12 Jakarta**. Melalui sistem ini, setiap pelanggaran aturan sekolah memiliki bobot pengurangan poin yang jelas, dan setiap pencapaian akademik/non-akademik diapresiasi dengan penambahan poin kedisiplinan.

Sistem dilengkapi kontrol hak akses berbasis peran (RBAC) yang ketat, modul surat panggilan orang tua otomatis berbasis akumulasi poin, validasi bukti prestasi, serta antarmuka modern yang responsif di perangkat desktop maupun smartphone.

---

## ✨ Fitur Unggulan

- **🛡️ Multi-Role Access Control (5 Peran):**
  Akses dipisahkan secara ketat untuk Administrator, Guru/Pembina, Petugas K3, Pengurus OSIS, dan Siswa.
- **⚡ Pencatatan Pelanggaran Otomatis:**
  Pengurangan poin seketika sesuai aturan master tata tertib dengan riwayat lengkap kronologis kasus.
- **🏆 Apresiasi Prestasi Siswa:**
  Pencatatan prestasi lomba/kegiatan dengan verifikasi unggah dokumen bukti (PDF, JPG, DOCX).
- **📄 Cetak Rekapitulasi & Surat Panggilan:**
  Export data laporan harian/mingguan dan otomatisasi cetak format surat panggilan orang tua berstandar resmi (PDF).
- **🔍 Live Search & Filter Instan:**
  Pencarian data siswa dan guru berbasis AJAX dengan filter per tingkat kelas dan kompetensi keahlian/jurusan.
- **👤 Avatar Inisial Siswa Terpadu:**
  Privasi siswa terjaga tanpa beban penyimpanan foto berat; seluruh profil dan daftar tabel menggunakan inisial nama yang elegan dan cepat dimuat.
- **📊 Activity Logging:**
  Tabel `user_log` mencatat setiap sesi login berhasil beserta alamat IP, username, nama, dan role pengguna.
- **📱 Desain Responsif & Modern:**
  Dibangun dengan Tailwind CSS dan tipografi *Plus Jakarta Sans* untuk keterbacaan optimal.

---

## 🔐 Matriks Hak Akses (RBAC)

| Modul & Aksi | Administrator | Guru / Pembina | Petugas K3 | Pengurus OSIS | Siswa |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Lihat Direktori Guru** | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Kelola Master Guru (Tambah/Ubah/Hapus/Import)** | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Lihat Direktori Siswa** | ✅ | ✅ | ✅ | ✅ | Profil Sendiri |
| **Tambah Siswa (Formulir Manual)** | ✅ | ✅ | ✅ | ✅ | ❌ |
| **Kelola Siswa (Edit Biodata / Ubah Role / Import)**| ✅ | ✅ | ❌ | ❌ | ❌ |
| **Hapus Siswa & Reset Poin Global** | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Input Laporan Pelanggaran** | ✅ | ✅ | ✅ | ✅ | ❌ |
| **Hapus Kasus Pelanggaran (Pemulihan Poin)** | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Input Prestasi Siswa & Bukti Dokumen** | ✅ | ✅ | ✅ | ❌ | ❌ |
| **Hapus Catatan Prestasi** | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Lihat Master Ketentuan Poin** | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Tambah Master Aturan Pelanggaran & Prestasi** | ✅ | ✅ | ✅ | ✅ | ❌ |
| **Kelola Master Aturan (Ubah / Hapus / Import)** | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Lihat & Cetak Rekap Laporan / Unduh PDF** | ✅ | ✅ | ✅ | ✅ | ❌ |
| **Kelola Slider Login & Beranda** | ✅ | ❌ | ❌ | ❌ | ❌ |

---

## 🛡️ Penguatan Keamanan (Security Hardening)

Aplikasi telah melalui full audit dan penguatan keamanan berbasis standar **OWASP Top 10**:

1. **SQL Injection Prevention:**
   Seluruh query interaksi database (login, penambahan, penyuntingan, dan penghapusan) menggunakan **Prepared Statements** (`mysqli_prepare` & `bind_param`). Parameter filter AJAX divalidasi dengan casting `intval()` dan regex.
2. **Broken Access Control & Direct Endpoint Protection:**
   Setiap endpoint proses di direktori `php/hapus/`, `php/ubah/`, dan `php/import_*.php` diverifikasi dengan helper hak akses terpusat di `php/functions.php` (mencegah bypass URL langsung).
3. **Pencegahan IDOR (Insecure Direct Object Reference):**
   Pengubahan profil dan password memvalidasi kecocokan ID sesi pengguna yang aktif terhadap data target.
4. **Pencegahan Manipulasi Role via Cookie:**
   Mekanisme auto-login *Remember Me* tidak lagi mempercayai data role dari cookie klien; identitas dan level privilege diverifikasi langsung dari basis data server.
5. **Enkripsi Password Modern & Auto-Rehash:**
   Menggunakan algoritma Bcrypt (`PASSWORD_DEFAULT`). Dilengkapi fitur *transparent auto-upgrade* yang meng-upgrade hash kata sandi lama secara otomatis saat user melakukan login.
6. **Hardening Upload File:**
   Validasi ekstensi via allowlist ketat, pengecekan MIME-type server-side (`finfo_file`), pengacakan nama berkas kriptografis (`bin2hex(random_bytes(16))`), dan proteksi traversal path absolut.

---

## 🛠️ Teknologi yang Digunakan

- **Bahasa Pemrograman:** PHP 8.x (Native Procedural Clean Architecture)
- **Basis Data:** MySQL / MariaDB (Driver `mysqli`)
- **Frontend & UI:** HTML5, Tailwind CSS (CDN), Bootstrap Icons
- **Ekspor Dokumen & Spreadsheet:**
  - [DOMPDF](https://github.com/dompdf/dompdf) untuk render PDF surat pemanggilan
  - [SimpleXLSX](https://github.com/shuchkin/simplexlsx) & [SimpleXLSXGen](https://github.com/shuchkin/simplexlsxgen) untuk impor/ekspor data Excel

---

## 📁 Struktur Direktori

```text
skorkita/
├── ajax/                      # Endpoint pemrosesan pencarian AJAX
│   ├── cariguru.php           # Live search data guru
│   └── carisiswa.php          # Live search data siswa + filter kelas & jurusan
├── css/                       # Stylesheet kustom & aset visual
├── dokumen/                   # Direktori penyimpanan bukti dokumen prestasi (.gitkeep)
├── foto_siswa/                # Direktori penyimpanan runtime foto siswa (.gitkeep)
├── img/                       # Logo SMKN 12 Jakarta & gambar komponen statis
├── js/                        # Script interaktivitas & AJAX handler
├── php/                       # Core modul backend & halaman operasional
│   ├── hapus/                 # Handler endpoint penghapusan terproteksi RBAC
│   ├── ubah/                  # Handler endpoint modifikasi data terproteksi
│   ├── data_guru.php          # Halaman detail & profil guru
│   ├── data_siswa.php         # Halaman profil siswa, riwayat poin, & log kasus
│   ├── functions.php          # Fungsi terpusat, RBAC helpers, & koneksi DB
│   ├── guru.php               # Direktori data guru pembina
│   ├── ktnpelanggaran.php     # Master ketentuan tata tertib & prestasi
│   ├── lapor.php              # Formulir pencatatan pelanggaran & prestasi
│   ├── laporan.php            # Rekap riwayat laporan kedisiplinan
│   ├── login.php              # Portal autentikasi multi-role
│   ├── logout.php             # Pembersihan sesi dan cookie aman
│   └── siswa.php              # Direktori manajemen siswa & monitoring poin
├── db_skorkita_development.sql# Skema & data awal basis data
├── index.php                  # Halaman beranda portal
├── .gitignore                 # Filter pelacakan git khusus source code web
└── README.md                  # Dokumentasi proyek
```

---

## 🚀 Panduan Instalasi & Penggunaan

### 1. Prasyarat Sistem
- Web Server (**Apache 2.4+** dengan `AllowOverride All` & `mod_headers`, **Nginx**, atau PHP Built-in Server untuk pengembangan lokal)
- **PHP 8.0+** (teruji hingga PHP 8.5)
- Ekstensi PHP aktif: `mysqli`, `fileinfo`, `gd`, `mbstring`, `dom`, `iconv`, `zip`
- **MySQL 5.7+** atau **MariaDB 10.3+**

### 2. Kloning Repositori
```bash
git clone https://github.com/RezaShptrx/pelanggaranWeb.git
cd pelanggaranWeb
```

### 3. Konfigurasi Lingkungan (`.env`)
Salin berkas [.env.example](.env.example) menjadi `.env`, lalu sesuaikan nilai konfigurasi:
```bash
cp .env.example .env
```
Isi `.env` sesuai lingkungan Anda:
```ini
APP_ENV=production
APP_DEBUG=false

# Ganti dengan string acak minimal 32 karakter (untuk tanda tangan cookie Remember Me)
APP_KEY=ganti_dengan_random_secret_key_minimal_32_karakter_acak

# Koneksi Database MySQL / MariaDB
DB_HOST=localhost
DB_PORT=3306
DB_NAME=db_skorkita_development
DB_USER=root
DB_PASS=password_database_anda
```
> Untuk pengembangan lokal, Anda dapat menyetel `APP_ENV=local` dan `APP_DEBUG=true`.

### 4. Konfigurasi & Impor Basis Data
1. Buka phpMyAdmin, HeidiSQL, DBeaver, atau terminal MySQL.
2. Buat basis data baru:
   ```sql
   CREATE DATABASE db_skorkita_development CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```
3. Impor berkas [db_skorkita_development.sql](db_skorkita_development.sql) ke database tersebut:
   ```bash
   mysql -u root -p db_skorkita_development < db_skorkita_development.sql
   ```

### 5. Menjalankan Aplikasi (Lokal & Produksi)
- **Pengembangan Lokal (XAMPP / Laragon / FlyEnv / Built-in Server):**
  ```bash
  php -S localhost:8000
  ```
  Akses di peramban: `http://localhost:8000`
- **Deploy Produksi:**
  - Pastikan folder `dokumen/`, `foto_siswa/`, dan `img/` memiliki izin tulis (`writable`) oleh web server.
  - **Apache:** Aturan proteksi `.env`, `.sql`, `php/functions.php`, serta pemblokiran eksekusi PHP di `dokumen/` dan `img/` sudah tersedia di [.htaccess](.htaccess), [php/.htaccess](php/.htaccess), [dokumen/.htaccess](dokumen/.htaccess), dan [img/.htaccess](img/.htaccess). Pastikan `AllowOverride All` aktif pada VirtualHost.
  - **Nginx:** Blokir akses ke `.env`, `*.sql`, `php/functions.php`, `php/SimpleXLSX*.php`, `php/dompdf/`, dan nonaktifkan eksekusi `.php` di `/dokumen/` serta `/img/` melalui blok `server {}`.

### 6. Panduan Penggunaan Singkat
1. **Login (`php/login.php`):** Masuk menggunakan **NIP/NUPTK** (16/18 digit untuk Admin/Guru) atau **NIS** (5 digit untuk Siswa/OSIS/K3). Aktifkan *Ingat sesi saya* bila perlu.
2. **Manajemen Data Master:**
   - **Administrator** mengelola data guru (`php/guru.php`), siswa (`php/siswa.php`), slider beranda/login (`index.php`), dan fitur **Reset Poin Tahunan** (dengan verifikasi frasa konfirmasi, CSRF, dan kata sandi admin).
   - Data guru, siswa, dan ketentuan pelanggaran dapat diimpor massal memakai berkas `.xlsx` melalui template resmi di `php/download_template.php`.
3. **Pencatatan Pelanggaran & Prestasi (`php/lapor.php`):**
   - Pilih tingkat kelas, jurusan, lalu nama siswa (otomatis via AJAX).
   - Pada tab **Pelanggaran**, pilih satu atau lebih jenis pelanggaran untuk mengurangi poin siswa otomatis.
   - Pada tab **Prestasi** (Admin, Guru, K3), pilih capaian prestasi dan unggah bukti (`pdf`, `doc`, `docx`, `jpg`, `png`, maks 10 MB) untuk menambah poin siswa.
4. **Rekap Laporan & Cetak PDF (`php/laporan.php`):** Filter laporan harian berdasarkan tanggal, pratinjau dokumen, lalu unduh rekap PDF resmi melalui `php/export_pdf.php`.
5. **Portal Siswa (`php/halaman_siswa.php`):** Siswa dapat memantau saldo poin, riwayat pelanggaran (`php/riwayat_pelanggaran.php`), buku tata tertib (`php/ketentuan_siswa.php`), serta memperbarui email atau kata sandi pribadi.

---

## 👥 Akun Pengujian (Testing Accounts)

Untuk mempermudah validasi seluruh fitur dan izin RBAC, gunakan akun contoh berikut:

| Peran (Role) | Username (NIP / NIS) | Password Default | Catatan Hak Akses |
| :--- | :--- | :--- | :--- |
| **Administrator** | `198001012005011001` | *NIP Pengguna* | Akses penuh seluruh master data, reset poin, slider |
| **Guru / Pembina** | `198502152010012002` | *NIP Pengguna* | Lihat guru, kelola siswa, lapor/hapus pelanggaran |
| **Petugas K3** | `12217` | `12217` | Input pelanggaran, tambah siswa, tambah ketentuan |
| **Pengurus OSIS** | `12178` | `12178` | Input pelanggaran, tambah siswa, tambah ketentuan |
| **Siswa Reguler** | `12219` | `12219` | Akses read-only profil pribadi dan histori poin |

*(Catatan: Saat login pertama kali menggunakan password default, sistem otomatis meng-upgrade hash password ke Bcrypt).*

---

## 📄 Lisensi & Kontributor

- **Pengembang:** Tim Rekayasa Perangkat Lunak (RPL) SMK Negeri 12 Jakarta
- **Lisensi:** Didistribusikan di bawah lisensi [MIT](LICENSE). Bebas digunakan dan dikembangkan untuk keperluan institusi pendidikan.

<div align="center">
  <sub>Membangun Karakter, Disiplin & Integritas Siswa — SMK Negeri 12 Jakarta</sub>
</div>

