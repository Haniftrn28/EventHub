# 🎟️ EventHub - Sistem Manajemen Pendaftaran Event

EventHub adalah aplikasi berbasis web untuk manajemen pendaftaran event yang dibangun menggunakan arsitektur **MVC (Model-View-Controller)** murni dan konsep **OOP (Object-Oriented Programming)** pada PHP. Aplikasi ini dirancang untuk memenuhi tugas UAS Pemrograman Web.

## 👤 Identitas Pengembang
* **Nama:** Hani Fitriani
* **NIM:** 251011700443
* **Kategori UAS:** Data Pendaftaran Event (Digit NIM Terakhir: 3)

## 🚀 Fitur Utama
1. **Autentikasi & Validasi Role (Session Management):**
   * **Admin:** Mengelola panel analitik, form input/edit data, pencarian pintar, hapus log, dan laporan keuangan.
   * **Peserta (User):** Katalog riwayat event pribadi (Data Privacy Filter) dan form pendaftaran event mendatang secara mandiri.
2. **Keamanan Enkripsi:** Password diamankan menggunakan algoritma `password_hash()` dan diverifikasi dengan `password_verify()`.
3. **Modul Finansial:** Kalkulasi otomatis omset kotor dan laba bersih perusahaan secara real-time berbasis data kepesertaan.
4. **Ekspor Data:** Fitur cetak laporan instan langsung ke format Microsoft Excel (.xls).
5. **UI Komponen Terintegrasi:** Menggunakan Bootstrap 5 murni yang bekerja 100% secara offline tanpa internet, dilengkapi fitur grafis penampil password (*line icons*).

## 🛠️ Teknologi yang Digunakan
* **Backend:** PHP 8.x (OOP & MVC Architecture)
* **Frontend:** HTML5, CSS3, Bootstrap 5 (Lokal Offline)
* **Database:** MySQL / MariaDB (Driver mysqli)
* **Tools:** Laragon / XAMPP, DBeaver / phpMyAdmin

## 🗄️ Struktur Database (`EventHub`)
Project ini membutuhkan database bernama **`EventHub`** dengan dua tabel utama:
* `users` (id_user BIGINT, username, password, role)
* `events` (id_event VARCHAR, nama_pendaftar, nama_event, tanggal_daftar, bukti_bayar)

## 💻 Cara Menjalankan Project di Lokal
1. Download atau Clone repository ini.
2. Pindahkan folder `uas_251011700443_data_pendaftaran_event` ke dalam direktori `C:/xampp/htdocs/` atau `C:/laragon/www/`.
3. Nyalakan Apache dan MySQL pada Control Panel server Anda.
4. Buka phpMyAdmin / DBeaver, buat database baru bernama `EventHub`, lalu import skrip SQL yang disediakan.
5. Akses website melalui browser di URL: `http://localhost/uas_251011700443_data_pendaftaran_event/index.php`.

## 🔐 Akun Demo Uji Coba
* **Admin:** Username: `Administrator_hani` | Password: `admin123`
* **Peserta:** Username: `budi_santoso` | Password: `user123`
