<?php
session_start();
require '../../dbconnection/koneksi.php';

// Ambil daftar penyakit & gejala untuk form
$penyakitList = $conn->query("SELECT kode_penyakit, nama_penyakit FROM penyakit")->fetchAll(PDO::FETCH_ASSOC);
$gejalaList = $conn->query("SELECT kode_gejala, nama_gejala FROM gejala")->fetchAll(PDO::FETCH_ASSOC);

// Proses Tambah Relasi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_penyakit = $_POST['kode_penyakit'];
    $gejala_terpilih = $_POST['gejala'];

    foreach ($gejala_terpilih as $kode_gejala) {
        $stmt = $conn->prepare("INSERT INTO relasi (kode_penyakit, kode_gejala) VALUES (?, ?)");
        $stmt->execute([$kode_penyakit, $kode_gejala]);
    }

    echo "<script>alert('Relasi berhasil ditambahkan!'); window.location.href='../relasi.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Relasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <main class="p-6 w-full max-w-2xl mx-auto bg-white rounded-lg shadow-md mt-10">
        <h1 class="text-2xl font-bold text-gray-700 mb-6">Tambah Relasi</h1>
        <form method="POST">
            <!-- Pilih Penyakit -->
            <div class="mb-4">
                <label class="block text-gray-700">Pilih Penyakit:</label>
                <select name="kode_penyakit" required class="w-full p-2 border rounded-md focus:ring focus:ring-green-300">
                    <?php foreach ($penyakitList as $p): ?>
                        <option value="<?php echo $p['kode_penyakit']; ?>">
                            <?php echo $p['kode_penyakit'] . " - " . $p['nama_penyakit']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Pilih Gejala -->
            <div class="mb-4">
                <label class="block text-gray-700">Pilih Gejala (Bisa lebih dari satu):</label>
                <div class="grid grid-cols-2 gap-2">
                    <?php foreach ($gejalaList as $g): ?>
                        <label class="flex items-center">
                            <input type="checkbox" name="gejala[]" value="<?php echo $g['kode_gejala']; ?>" class="mr-2">
                            <span><?php echo $g['kode_gejala'] . " - " . $g['nama_gejala']; ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded shadow-md hover:bg-green-700">
                Simpan
            </button>
            <a href="../relasi.php" class="bg-gray-500 text-white px-4 py-2 rounded shadow-md hover:bg-gray-600">Batal</a>
        </form>
    </main>
</body>
</html>
