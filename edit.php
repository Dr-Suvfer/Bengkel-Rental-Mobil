<?php
include 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM bengkel WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    die("Data tidak ditemukan! <a href='index.php'>Kembali</a>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bengkel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
<section class="py-16">
    <div class="max-w-xl mx-auto px-4">
        <div class="bg-white rounded-xl shadow p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Bengkel</h1>

            <form action="proses-edit.php" method="POST" class="space-y-4">
                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <div>
                    <label class="block font-semibold mb-1">Nama Bengkel</label>
                    <input type="text" name="nama_bengkel" required
                           value="<?= htmlspecialchars($data['nama_bengkel']); ?>"
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Lokasi</label>
                    <input type="text" name="lokasi" required
                           value="<?= htmlspecialchars($data['lokasi']); ?>"
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Kontak</label>
                    <input type="text" name="kontak" required
                           value="<?= htmlspecialchars($data['kontak']); ?>"
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Jenis Layanan</label>
                    <input type="text" name="jenis_layanan" required
                           value="<?= htmlspecialchars($data['jenis_layanan']); ?>"
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Status</label>
                    <select name="status" class="w-full border rounded-lg px-3 py-2">
                        <option value="Aktif" <?= $data['status'] === 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="Nonaktif" <?= $data['status'] === 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>

                <div class="flex justify-between pt-2">
                    <a href="index.php" class="bg-gray-200 px-5 py-2 rounded-lg">Batal</a>
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</section>
</body>
</html>
