<?php
session_start();
require_once '../dbconnection/koneksi.php'; // Pastikan path ini benar

// =============================
// ✨ Definisi Rule Hardcode
// =============================
$rules = [
    'R01' => ['if' => ['G01', 'G02', 'G03'], 'then' => 'P01'],
    'R02' => ['if' => ['G01', 'G02'], 'then' => 'G03'],
    'R03' => ['if' => ['G01', 'G04', 'G07'], 'then' => 'P02'],
    'R04' => ['if' => ['G05', 'G06', 'G09'], 'then' => 'P03'],
    'R05' => ['if' => ['G06'], 'then' => 'G09'],
    'R06' => ['if' => ['G01', 'G07', 'G08'], 'then' => 'P04'],
    'R07' => ['if' => ['G04', 'G10'], 'then' => 'P05'],
    'R08' => ['if' => ['G04', 'G07'], 'then' => 'G10'],
    'R09' => ['if' => ['G03', 'G04', 'G07'], 'then' => 'P06'],
    'R10' => ['if' => ['G03', 'G08', 'G10'], 'then' => 'P07'],
];

// Ambil semua kode THEN yang merupakan GEJALA (G..)
$then_gejala = [];
foreach ($rules as $r) {
    if (substr($r['then'], 0, 1) === 'G') {
        $then_gejala[] = $r['then'];
    }
}

// =============================
// 🔎 Ambil daftar gejala dari database,
// kecuali yang ada di $then_gejala
// =============================
$query = "SELECT * FROM gejala";
$gejala_all = $conn->query($query)->fetchAll(PDO::FETCH_ASSOC);

$gejala = array_filter($gejala_all, function($g) use ($then_gejala) {
    return !in_array($g['kode_gejala'], $then_gejala);
});

// =============================
// 📝 Jika form dikirim
// =============================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jawaban = $_POST['jawaban'];
    $_SESSION['jawaban_gejala'] = $jawaban; // Simpan jawaban di session
    header("Location: backend/proses_diagnosafc.php"); // Arahkan ke proses diagnosa
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Pasien</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">
  <!-- Sidebar -->
  <?php include '../assets/sidebar/sidebar_pasien.php'; ?>

  <!-- Main Content -->
  <main class="ml-64 p-6 w-full">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Konsultasi</h1>
    </div>

    <!-- Form Konsultasi -->
    <div class="bg-white p-8 rounded-lg shadow-lg">
      <h2 class="text-xl font-semibold text-gray-700 mb-6">Form Konsultasi</h2>
      <form method="POST" action="">
        <table class="table-auto w-full text-sm text-left border border-gray-300">
          <thead>
            <tr class="bg-purple-600 text-white">
              <th class="border border-gray-300 p-3 text-center">No</th>
              <th class="border border-gray-300 p-3">Pertanyaan</th>
              <th class="border border-gray-300 p-3 text-center">Jawaban</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php $no = 1; foreach ($gejala as $g) : ?>
            <tr class="hover:bg-gray-100">
              <td class="border border-gray-300 p-3 text-center font-medium text-gray-700"><?= $no++; ?></td>
              <td class="border border-gray-300 p-3 font-medium text-gray-700">Apakah <?= htmlspecialchars($g['nama_gejala']); ?>?</td>
              <td class="border border-gray-300 p-3 text-center">
                <label class="inline-flex items-center mx-2">
                  <input type="radio" name="jawaban[<?= $g['kode_gejala']; ?>]" value="iya" required class="hidden peer">
                  <span class="px-4 py-2 border rounded-lg text-purple-600 border-purple-600 peer-checked:bg-purple-600 peer-checked:text-white cursor-pointer">Ya</span>
                </label>
                <label class="inline-flex items-center mx-2">
                  <input type="radio" name="jawaban[<?= $g['kode_gejala']; ?>]" value="tidak" required class="hidden peer">
                  <span class="px-4 py-2 border rounded-lg text-red-600 border-red-600 peer-checked:bg-red-600 peer-checked:text-white cursor-pointer">Tidak</span>
                </label>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="mt-8 flex justify-center">
          <button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow">
            Lanjutkan
          </button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
\end{code}