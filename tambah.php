<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bengkel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
<section class="py-16">
    <div class="max-w-xl mx-auto px-4">
        <div class="bg-white rounded-xl shadow p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Tambah Bengkel</h1>

            <form action="proses-tambah.php" method="POST" class="space-y-4">

                <div>
                    <label class="block font-semibold mb-1">Nama Bengkel</label>
                    <input type="text" name="nama_bengkel" required
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Lokasi</label>
                    <input type="text" name="lokasi" required
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Kontak</label>
                    <input type="text" name="kontak" required
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Jenis Layanan</label>
                    <input type="text" name="jenis_layanan" required
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Status</label>
                    <select name="status" class="w-full border rounded-lg px-3 py-2">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="flex justify-between pt-2">
                    <a href="index.php" class="bg-gray-200 px-5 py-2 rounded-lg">Batal</a>
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</section>
</body>
</html>
