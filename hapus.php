<?php
include 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM bengkel WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=" . urlencode("Data berhasil dihapus"));
        exit();
    }

    echo "Gagal menghapus data: " . mysqli_error($koneksi);
    exit();
}

header("Location: index.php");
exit();
