# UTS Desain dan Pemrograman Web Lanjutan

**Institut Sains dan Bisnis Atma Luhur — Semester Ganjil 2026/2027**

| | |
|---|---|
| Nama | **INDRA IRIANSA** |
| NIM | **2522510005** (3 digit terakhir: **005**) |
| Dosen | Sujono, M.Kom |
| Framework | CodeIgniter 3.1.13 + Bootstrap 4 |

## Jawaban per soal

| Soal | Keterangan | File |
|---|---|---|
| 1 | Field tabel `penyewa` diberi akhiran 005 | `database/db_rental005.sql` |
| 2 | Controller, Model, View | `application/controllers/Penyewa_C005.php`<br>`application/models/Penyewa_M005.php`<br>`application/views/create_penyewaview005.php` |
| 3 | Halaman daftar penyewa (Gambar 1) | `application/views/penyewaview005.php` |
| 4 | Halaman Entri Data Penyewa, `name` input berakhiran 005 | `application/views/create_penyewaview005.php` |
| 5 | Edit & Hapus data | `application/views/edit_penyewaview005.php`, method `edit()`, `update()`, `hapus()` |
| 6 | Diakses lewat menu; simpan, ubah, hapus berjalan | Menu **Master Data → Penyewa** di `application/views/layout005/header.php` |
| 7 | Dikirim lewat repository GitHub | repository ini |

### Struktur tabel `penyewa`

| No | Nama Field | Type | Length |
|---|---|---|---|
| 1 | user_plg005 (Primary Key) | Varchar | 50 |
| 2 | Sandi005 | Varchar | 225 |
| 3 | Nik005 | Varchar | 20 |
| 4 | nm_lngkp005 | Varchar | 100 |
| 5 | no_hp005 | Varchar | 20 |
| 6 | almt_lngkp005 | Varchar | 20 |
| 7 | ft_ktp | Varchar | 255 |
| 8 | ft_sim_a | Varchar | 255 |

### Nama input pada form

`username005`, `password005`, `nik005`, `nama005`, `nohp005`, `alamat005`, `ft_ktp005`, `ft_sim_a005`

## Cara menjalankan (XAMPP)

1. Salin folder `uts_web_2522510005` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih `database/db_rental005.sql` → **Go**.
   (Database `db_rental005` dan tabel `penyewa` akan dibuat otomatis.)
4. Buka `http://localhost/uts_web_2522510005/`.
5. Klik menu **Master Data → Penyewa**.

Koneksi database default: host `localhost`, user `root`, password kosong
(ubah di `application/config/database.php` jika berbeda).

## URL

| Halaman | URL |
|---|---|
| Dashboard | `index.php/Dashboard` |
| Daftar penyewa | `index.php/Penyewa_C005` |
| Tambah | `index.php/Penyewa_C005/tambah` |
| Ubah | `index.php/Penyewa_C005/edit/{username}` |

## Fitur

- Kode username otomatis (U0001, U0002, …) dan pengecekan username ganda
- Validasi semua input (pesan berbahasa Indonesia)
- Kata sandi disimpan terenkripsi (`password_hash`)
- Upload Foto KTP & SIM A (JPG/JPEG/PNG, maks. 2 MB) ke `uploads/penyewa/`
- Ubah data: kata sandi & foto hanya diganti jika diisi; foto lama otomatis dihapus
- Hapus data dengan konfirmasi; file foto ikut terhapus
- Proteksi CSRF aktif
