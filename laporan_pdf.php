<?php
// Memanggil library FPDF
$fpdfPath = __DIR__ . '/fpdf.php';
if (!file_exists($fpdfPath)) {
    die("File fpdf.php tidak ditemukan. Silakan download library FPDF dan ekstrak ke folder ini.");
}
require $fpdfPath;

// Instance object dan memberikan pengaturan halaman PDF
$pdf = new FPDF('L', 'mm', 'A5');
// Membuat halaman baru
$pdf->AddPage();
// Setting jenis font yang akan digunakan
$pdf->SetFont('Arial', 'B', 16);
// Mencetak string judul
$pdf->Cell(190, 7, 'SEKOLAH MENENGAH KEJURUSAN NEGERI 2 LANGSA', 0, 1, 'C');
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 7, 'DAFTAR SISWA KELAS IX JURUSAN REKAYASA PERANGKAT LUNAK', 0, 1, 'C');

// Memberikan space ke bawah agar tidak terlalu rapat
$pdf->Cell(10, 7, '', 0, 1);

// Header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(25, 6, 'NIM', 1, 0);
$pdf->Cell(80, 6, 'NAMA MAHASISWA', 1, 0);
$pdf->Cell(32, 6, 'NO HP', 1, 0);
$pdf->Cell(30, 6, 'TANGGAL LHR', 1, 1);

// Isi tabel dari database MySQL
$pdf->SetFont('Arial', '', 10);

include 'koneksi.php';
$mahasiswa = mysqli_query($connect, "SELECT nim, nama_lengkap, no_hp, tanggal_lahir FROM mahasiswa ORDER BY nim ASC");
if ($mahasiswa) {
    while ($row = mysqli_fetch_assoc($mahasiswa)) {
        $pdf->Cell(25, 6, $row['nim'], 1, 0);
        $pdf->Cell(80, 6, $row['nama_lengkap'], 1, 0);
        $pdf->Cell(32, 6, $row['no_hp'], 1, 0);
        $pdf->Cell(30, 6, $row['tanggal_lahir'], 1, 1);
    }
}

$pdf->Output();
