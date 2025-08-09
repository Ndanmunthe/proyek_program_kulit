<?php
session_start();
require '../dbconnection/koneksi.php';

// Cek apakah user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Ambil semua data penyakit
$query = $conn->query("SELECT * FROM penyakit");
$penyakit = $query->fetchAll(PDO::FETCH_ASSOC);

/*
// Tambah atau Edit Penyakit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_penyakit = isset($_POST['id_penyakit']) ? $_POST['id_penyakit'] : '';
    $kode_penyakit = htmlspecialchars($_POST['kode_penyakit']);
    $nama_penyakit = htmlspecialchars($_POST['nama_penyakit']);
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $solusi = htmlspecialchars($_POST['solusi']);

    // Upload Gambar
    $gambar_path = "";
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../assets/gambar/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check file type
        $allowed_types = array("jpg", "jpeg", "png", "gif");
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                $gambar_path = $target_file;
            } else {
                echo "<script>alert('Gagal mengupload gambar.');</script>";
            }
        } else {
            echo "<script>alert('Hanya file JPG, JPEG, PNG, dan GIF yang diperbolehkan.');</script>";
        }
    }

    if ($id_penyakit == "") {
        // Cek apakah kode penyakit sudah ada
        $cekKode = $conn->prepare("SELECT * FROM penyakit WHERE kode_penyakit = ?");
        $cekKode->execute([$kode_penyakit]);

        if ($cekKode->rowCount() > 0) {
            echo "<script>alert('Kode Penyakit sudah digunakan!');</script>";
        } else {
            $stmt = $conn->prepare("INSERT INTO penyakit (kode_penyakit, nama_penyakit, deskripsi, solusi, gambar) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$kode_penyakit, $nama_penyakit, $deskripsi, $solusi, $gambar_path]);
            echo "<script>alert('Penyakit berhasil ditambahkan!'); window.location.href='penyakit.php';</script>";
        }
    } else {
        if ($gambar_path != "") {
            $stmt = $conn->prepare("UPDATE penyakit SET kode_penyakit=?, nama_penyakit=?, deskripsi=?, solusi=?, gambar=? WHERE id_penyakit=?");
            $stmt->execute([$kode_penyakit, $nama_penyakit, $deskripsi, $solusi, $gambar_path, $id_penyakit]);
        } else {
            $stmt = $conn->prepare("UPDATE penyakit SET kode_penyakit=?, nama_penyakit=?, deskripsi=?, solusi=? WHERE id_penyakit=?");
            $stmt->execute([$kode_penyakit, $nama_penyakit, $deskripsi, $solusi, $id_penyakit]);
        }
        echo "<script>alert('Penyakit berhasil diperbarui!'); window.location.href='penyakit.php';</script>";
    }
}

// Hapus Penyakit
if (isset($_GET['hapus'])) {
    $id_penyakit = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM penyakit WHERE id_penyakit=?");
    $stmt->execute([$id_penyakit]);
    echo "<script>alert('Penyakit berhasil dihapus!'); window.location.href='penyakit.php';</script>";
}*/
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manajemen Penyakit - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

  <!-- Sidebar -->
  <?php include '../assets/sidebar/sidebar_admin.php'; ?>

  <!-- Main Content -->
  <main class="ml-64 p-6 w-full">
    <h1 class="text-2xl font-bold text-gray-700 mb-6">Manajemen Penyakit</h1>


    <!--
    Form Tambah Penyakit 
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
      <h2 class="text-xl font-bold text-gray-700 mb-4">Tambah Penyakit</h2>
      <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
        <div>
          <label class="block text-gray-700">Kode Penyakit</label>
          <input type="text" name="kode_penyakit" required class="w-full border border-gray-300 px-3 py-2 rounded-md">
        </div>
        <div>
          <label class="block text-gray-700">Nama Penyakit</label>
          <input type="text" name="nama_penyakit" required class="w-full border border-gray-300 px-3 py-2 rounded-md">
        </div>
        <div>
          <label class="block text-gray-700">Deskripsi</label>
          <textarea name="deskripsi" rows="3" required class="w-full border border-gray-300 px-3 py-2 rounded-md"></textarea>
        </div>
        <div>
          <label class="block text-gray-700">Solusi</label>
          <textarea name="solusi" rows="3" required class="w-full border border-gray-300 px-3 py-2 rounded-md"></textarea>
        </div>
        <div>
          <label class="block text-gray-700">Gambar</label>
          <input type="file" name="gambar" accept="image/*" class="w-full border border-gray-300 px-3 py-2 rounded-md">
        </div>
        <div>
          <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-md hover:bg-purple-700">Tambah Penyakit</button>
        </div>
      </form>
    </div> -->

    <!-- Tabel Penyakit -->
    <div class="bg-white p-6 rounded-lg shadow-md mt-4 overflow-x-auto">
      <h2 class="text-xl font-bold text-gray-700 mb-4">List Penyakit</h2>
      <table class="min-w-full border-collapse">
        <thead>
          <tr class="bg-purple-500 text-white">
            <th class="p-3 text-left">Kode</th>
            <th class="p-3 text-left">Nama Penyakit</th>
            <th class="p-3 text-center">Deskripsi</th>
            <th class="p-3 text-center">Solusi</th>
            <th class="p-3 text-center">Gambar</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($penyakit as $item): ?>
          <tr class="border-b hover:bg-gray-100">
            <td class="p-3"><?php echo $item['kode_penyakit']; ?></td>
            <td class="p-3"><?php echo $item['nama_penyakit']; ?></td>
            <td class="p-3 text-center whitespace-pre-line"><?php echo nl2br(htmlspecialchars($item['deskripsi'])); ?></td>
            <td class="p-3 text-center whitespace-pre-line"><?php echo nl2br(htmlspecialchars($item['solusi'])); ?></td>
           <td class="p-3 text-center">
            <?php if ($item['gambar']): ?>
                <img src="<?php echo $item['gambar']; ?>" alt="" class="mx-auto w-48 h-38 object-cover rounded-lg shadow-md">
            <?php else: ?>
                <span class="text-gray-400 italic">Tidak ada gambar</span>
            <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </main>
</body>
</html>
