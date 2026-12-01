# SPPD - Surat Permohonan Perjalanan Dinas

Aplikasi web untuk mengelola pengajuan perjalanan dinas, mulai dari permohonan, persetujuan, penerbitan surat SPPD, sampai laporan. Tugas Akhir SMK jurusan RPL tahun 2022 oleh **Rucirasatti Nariswana** (XII RPL C).

## Alur

`Diajukan` → `Disetujui` / `Ditolak` → `Dilaksanakan` (surat perintah dibuat) → `Selesai` (laporan diunggah)

## Level pengguna

| Level | Tugas |
|---|---|
| Pemohon (Anggota) | Mengajukan permohonan dan mengisi laporan setelah perjalanan selesai |
| Petugas | Menyetujui/menolak permohonan, menerbitkan surat SPPD, mencetak arsip |
| Admin | Seluruh fitur di atas, ditambah mengelola pengguna dan akun |

## Teknologi

- PHP, CodeIgniter 3.1.13 (versi asli 2022 memakai 3.1.11)
- MySQL / MariaDB
- Bootstrap, jQuery, Knockout.js, DataTables

Diuji dengan PHP 8.2.12 dan MariaDB 10.4.32 (versi bawaan XAMPP).

## Cara menjalankan (XAMPP)

1. Letakkan isi repo ini di `C:\xampp\htdocs\SPPD`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Di phpMyAdmin, buat database `db_sppd`, lalu import `database/db_sppd.sql`.
4. Buka <http://localhost/SPPD>.

Jika folder atau pengaturan database berbeda, sesuaikan `application/config/config.php` (`base_url`) dan `application/config/database.php`.

## Akun contoh

| Level | Username | Password |
|---|---|---|
| Admin | `admin` | `admin` |
| Petugas | `petugas` | `petugas` |
| Pemohon | `pemohon` | `pemohon` |

## Struktur folder

| Folder | Isi |
|---|---|
| `application/` | Controller, model, view, dan konfigurasi |
| `assets/` | CSS, JavaScript, gambar |
| `database/` | Dump SQL |
| `system/` | Core CodeIgniter |
| `upload/` | PDF undangan dan laporan (isinya tidak disertakan) |

## Catatan

- NIP, alamat, nomor HP, dan email di dump SQL telah disamarkan. File unggahan tidak disertakan, jadi tautan PDF pada data contoh tidak dapat dibuka.
- **Jangan dipasang di server publik.** Proyek ini diarsipkan apa adanya dan masih memiliki celah: SQL injection, password tanpa hash, dan halaman admin yang belum dibatasi per level di sisi server.
- Bug yang diketahui: lama perjalanan di surat selalu "1 Hari", dan query dropdown peserta bisa gagal di Linux karena perbedaan huruf besar/kecil alias tabel.
