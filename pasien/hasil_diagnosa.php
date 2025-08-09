<?php
session_start();

// Cek apakah hasil diagnosa tersedia
if (!isset($_SESSION['hasil_diagnosa'])) {
    header("Location: konsultasi.php");
    exit;
}

// Ambil hasil diagnosa dari session
$hasil = $_SESSION['hasil_diagnosa'];

// Format data hasil
$penyakit_terdiagnosa = $hasil['penyakit'] ?? 'Tidak Diketahui';
$nilai_cf = $hasil['nilai_cf'] ?? 0;
$persentase = round($nilai_cf * 100, 2);
$solusi = $hasil['solusi'] ?? 'Solusi belum tersedia.';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosa</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f0f2f5;
        }

        .container {
            margin-top: 60px;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            margin-top: 20px;
        }

        .text-persentase {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="text-center mb-4">Hasil Diagnosa</h2>

        <div class="alert alert-info text-center">
            <p><strong>Penyakit Terdiagnosa:</strong> <?= htmlspecialchars($penyakit_terdiagnosa); ?></p>
            <p><strong>Nilai CF:</strong> <?= $nilai_cf; ?> (<?= $persentase; ?>%)</p>
            <p><strong>Solusi:</strong> <?= nl2br(htmlspecialchars($solusi)); ?></p>
        </div>

        <div class="text-center">
            <a href="konsultasi.php" class="btn btn-primary">Konsultasi Ulang</a>
        </div>
    </div>
</body>

</html>
