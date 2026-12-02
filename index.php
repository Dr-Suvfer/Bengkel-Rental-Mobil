<?php
include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM bengkel ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Bengkel Maintenance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Bengkel Maintenance</h1>
                <p class="text-gray-500 mt-2">Pengelolaan data bengkel mitra perawatan kendaraan.</p>
            </div>

            <a href="tambah.php" class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                + Tambah Bengkel
            </a>
        </div>

        <?php if (isset($_GET['pesan'])): ?>
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-4">
                <?= htmlspecialchars($_GET['pesan']); ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-900 text-white">
                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Nama Bengkel</th>
                        <th class="p-4 text-left">Lokasi</th>
                        <th class="p-4 text-left">Kontak</th>
                        <th class="p-4 text-left">Jenis Layanan</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($data) > 0):
                    while ($row = mysqli_fetch_assoc($data)):
                ?>
                    <tr class="border-b">
                        <td class="p-4"><?= $no++; ?></td>
                        <td class="p-4 font-semibold"><?= htmlspecialchars($row['nama_bengkel']); ?></td>
                        <td class="p-4"><?= htmlspecialchars($row['lokasi']); ?></td>
                        <td class="p-4"><?= htmlspecialchars($row['kontak']); ?></td>
                        <td class="p-4"><?= htmlspecialchars($row['jenis_layanan']); ?></td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-sm <?= $row['status'] === 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700'; ?>">
                                <?= htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td class="p-4">
                            <a href="edit.php?id=<?= $row['id']; ?>" class="text-blue-600 mr-3">Edit</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="text-red-600"
                               onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php
                    endwhile;
                else:
                ?>
                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">Belum ada data bengkel.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</section>

</body>
</html>
