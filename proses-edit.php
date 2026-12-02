<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$id            = (int)($_POST['id'] ?? 0);
$nama_bengkel  = trim($_POST['nama_bengkel'] ?? '');
$lokasi        = trim($_POST['lokasi'] ?? '');
$kontak        = trim($_POST['kontak'] ?? '');
$jenis_layanan = trim($_POST['jenis_layanan'] ?? '');
$status        = $_POST['status'] ?? 'Aktif';

if ($id <= 0 || $nama_bengkel === '' || $lokasi === '' || $kontak === '' || $jenis_layanan === '') {
    die("Data tidak lengkap. <a href='index.php'>Kembali</a>");
}

$stmt = mysqli_prepare($koneksi,
    "UPDATE bengkel SET nama_bengkel = ?, lokasi = ?, kontak = ?, jenis_layanan = ?, status = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "sssssi", $nama_bengkel, $lokasi, $kontak, $jenis_layanan, $status, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?pesan=" . urlencode("Data berhasil diperbarui"));
    exit();
}

echo "Gagal mengubah data: " . mysqli_error($koneksi);
