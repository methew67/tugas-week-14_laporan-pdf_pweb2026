# Laporan PDF dari MySQL dengan FPDF (PHP)

Project ini berada di subfolder `laporan-fpdf/` agar tidak menimpa project login multi-user.

## Struktur File
- `database.sql` — Membuat database `tutorial` dan tabel `mahasiswa` beserta 4 data contoh.
- `koneksi.php` — Koneksi MySQLi ke database `tutorial`.
- `laporan_pdf.php` — Script generate PDF menggunakan library FPDF.
- `index.php` — Halaman preview tabel data dengan tombol **Cetak Laporan PDF**.

## Cara Menjalankan
1. Download library FPDF dari `https://www.fpdf.org/en/dl.php?v=181&f=zip` (atau versi terbaru di `https://www.fpdf.org/`), lalu ekstrak isi file `.zip` (termasuk `fpdf.php` dan folder `font/`) ke dalam folder `laporan-fpdf/`.
2. Copy folder `laporan-fpdf` ke `C:\xampp\htdocs\`.
3. Nyalakan **Apache** dan **MySQL** di XAMPP.
4. Import `database.sql` melalui **phpMyAdmin**.
5. Buka `http://localhost/laporan-fpdf/` atau langsung `http://localhost/laporan-fpdf/laporan_pdf.php`.
