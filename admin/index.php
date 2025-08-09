<?php
session_start();
require '../dbconnection/koneksi.php'; // Hubungkan ke database

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Ambil data jumlah penyakit, gejala, pengguna, dan rekam medis
$queryPenyakit = $conn->query("SELECT COUNT(*) as total FROM penyakit");
$queryGejala = $conn->query("SELECT COUNT(*) as total FROM gejala");
$queryPengguna = $conn->query("SELECT COUNT(*) as total FROM tabel_akun");
$queryRekamMedis = $conn->query("SELECT COUNT(*) as total FROM rekam_medis");

$totalPenyakit = $queryPenyakit->fetch(PDO::FETCH_ASSOC)['total'];
$totalGejala = $queryGejala->fetch(PDO::FETCH_ASSOC)['total'];
$totalPengguna = $queryPengguna->fetch(PDO::FETCH_ASSOC)['total'];
$totalRekamMedis = $queryRekamMedis->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <?php include '../assets/sidebar/sidebar_admin.php'; ?>

    <!-- Main Content -->
    <main class="ml-64 p-6 w-full">
        <h1 class="text-2xl font-bold text-gray-700 mb-6">Dashboard Admin</h1>

        <!-- Informasi tentang ADHD -->
        <div class="bg-white shadow-md p-6 rounded-lg mb-6">
            <h2 class="text-xl font-semibold mb-3">Penyakit Kulit Wajah</h2>
            <p class="text-gray-700 text-justify">
                Penyakit kulit wajah merupakan gangguan pada lapisan kulit yang muncul di area wajah dan dapat memengaruhi penampilan, kenyamanan, serta kepercayaan diri seseorang. Penyakit ini bisa bersifat ringan hingga berat, dengan gejala yang bervariasi seperti kemerahan, gatal, peradangan, bercak, benjolan, kulit kering, hingga pengelupasan. Penyebabnya beragam, mulai dari faktor hormonal, infeksi (bakteri, jamur, atau virus), reaksi alergi, iritasi akibat penggunaan produk kosmetik, hingga gangguan autoimun. Beberapa penyakit kulit wajah bersifat kronis dan kambuhan, sedangkan yang lain dapat sembuh dengan pengobatan yang tepat. Penanganan dini dan diagnosis yang akurat sangat penting untuk mencegah komplikasi serta mempercepat pemulihan. Oleh karena itu, pemahaman terhadap gejala dan faktor pemicu sangat membantu dalam upaya pencegahan dan pengelolaan penyakit kulit wajah.
            </p>
        </div>

        <!-- Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Box Penyakit -->
            <div class="bg-green-500 text-white p-6 rounded-lg shadow-lg flex flex-col items-center">
                <h2 class="text-lg font-semibold">Total Penyakit</h2>
                <p class="text-3xl font-bold"><?php echo $totalPenyakit; ?></p>
            </div>

            <!-- Box Gejala -->
            <div class="bg-blue-500 text-white p-6 rounded-lg shadow-lg flex flex-col items-center">
                <h2 class="text-lg font-semibold">Total Gejala</h2>
                <p class="text-3xl font-bold"><?php echo $totalGejala; ?></p>
            </div>

            <!-- Box Daftar Pengguna -->
            <div class="bg-yellow-500 text-white p-6 rounded-lg shadow-lg flex flex-col items-center">
                <h2 class="text-lg font-semibold">Total Pengguna</h2>
                <p class="text-3xl font-bold"><?php echo $totalPengguna; ?></p>
            </div>

            <!-- Box Rekam Medis -->
            <div class="bg-red-500 text-white p-6 rounded-lg shadow-lg flex flex-col items-center">
                <h2 class="text-lg font-semibold">Total Rekam Medis</h2>
                <p class="text-3xl font-bold"><?php echo $totalRekamMedis; ?></p>
            </div>
        </div>

        <!-- Gambar Tambahan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- Gambar 1 -->
            <div class="bg-white shadow-md p-4 rounded-lg flex flex-col items-center">
                <img src="../assets/gambar/kulit.jpg" alt="Gambar 1" class="w-full h-64 object-cover rounded-lg">
                <p class="mt-3 text-gray-700 text-center"></p>
            </div>

            <!-- Gambar 2 -->
            <div class="bg-white shadow-md p-4 rounded-lg flex flex-col items-center">
                <img src="../assets/gambar/kulitwajah.jpg" alt="Gambar 2" class="w-full h-64 object-cover rounded-lg">
                <p class="mt-3 text-gray-700 text-center"></p>
            </div>
        </div>
    </main>

</body>
</html>
