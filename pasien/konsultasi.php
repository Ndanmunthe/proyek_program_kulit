<?php
session_start();
require_once '../dbconnection/koneksi.php'; // Adjust path as necessary

// Fetch symptoms from the database
$gejala = [];
try {
    $stmt = $conn->query("SELECT kode_gejala, nama_gejala FROM gejala ORDER BY kode_gejala ASC");
    $gejala = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error fetching symptoms: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Penyakit Kulit</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 50px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="mb-4 text-center">Konsultasi Penyakit Kulit</h2>
        <form action="proses_diagnosa.php" method="POST">
            <?php if (!empty($gejala)): ?>
                <?php foreach ($gejala as $g): ?>
                    <div class="form-group">
                        <label for="gejala_<?php echo $g['kode_gejala']; ?>"><?php echo $g['nama_gejala']; ?>?</label>
                        <div>
                            <select class="form-control" name="bobot_gejala[<?php echo $g['kode_gejala']; ?>]" id="gejala_<?php echo $g['kode_gejala']; ?>">
                                <option value="0.0">Tidak</option>
                                <option value="0.4">Mungkin</option>
                                <option value="0.8">Hampir Pasti</option>
                                <option value="1.0">Pasti</option>
                            </select>
                        </div>
                    </div>
                <?php endforeach; ?>
                <button type="submit" class="btn btn-primary btn-block">Diagnosa</button>
            <?php else: ?>
                <p class="text-center">Tidak ada gejala yang ditemukan. Harap tambahkan gejala ke database.</p>
            <?php endif; ?>
        </form>
    </div>
</body>

</html>