<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$nama_bengkel  = trim($_POST['nama_bengkel'] ?? '');
$lokasi        = trim($_POST['lokasi'] ?? '');
$kontak        = trim($_POST['kontak'] ?? '');
$jenis_layanan = trim($_POST['jenis_layanan'] ?? '');
$status        = $_POST['status'] ?? 'Aktif';

if ($nama_bengkel === '' || $lokasi === '' || $kontak === '' || $jenis_layanan === '') {
    die("Semua kolom wajib diisi. <a href='tambah.php'>Kembali</a>");
}

$stmt = mysqli_prepare($koneksi,
    "INSERT INTO bengkel (nama_bengkel, lokasi, kontak, jenis_layanan, status) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $nama_bengkel, $lokasi, $kontak, $jenis_layanan, $status);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?pesan=" . urlencode("Data berhasil ditambahkan"));
    exit();
}

echo "Gagal menambah data: " . mysqli_error($koneksi);
