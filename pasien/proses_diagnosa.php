<?php
session_start();
require_once '../dbconnection/koneksi.php'; // pastikan koneksi PDO sudah benar

// Ambil input bobot gejala dari form
$bobot_gejala = $_POST['bobot_gejala'] ?? [];

if (empty($bobot_gejala)) {
    header("Location: konsultasi.php?error=1");
    exit;
}

// Ambil semua relasi gejala-penyakit dari database dengan PDO
$sql = "SELECT rg.kode_penyakit, rg.kode_gejala, rg.nilai_cf, p.nama_penyakit, p.solusi 
        FROM relasi_gejala rg 
        JOIN penyakit p ON rg.kode_penyakit = p.kode_penyakit";

$stmt = $conn->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Susun data relasi
$data_relasi = [];
foreach ($rows as $row) {
    $kode_penyakit = $row['kode_penyakit'];
    $kode_gejala = $row['kode_gejala'];
    $data_relasi[$kode_penyakit]['nama'] = $row['nama_penyakit'];
    $data_relasi[$kode_penyakit]['solusi'] = $row['solusi'];
    $data_relasi[$kode_penyakit]['gejala'][$kode_gejala] = $row['nilai_cf'];
}

// Tahap Forward Chaining + Perhitungan Certainty Factor
$hasil_diagnosa = [];
foreach ($data_relasi as $kode_penyakit => $data) {
    $cf_total = 0;
    $count_cf = 0;

    foreach ($data['gejala'] as $kode_gejala => $cf_pakar) {
        if (isset($bobot_gejala[$kode_gejala])) {
            $cf_user = $bobot_gejala[$kode_gejala];
            $cf_hasil = $cf_user * $cf_pakar;

            if ($count_cf == 0) {
                $cf_total = $cf_hasil;
            } else {
                $cf_total = $cf_total + $cf_hasil * (1 - $cf_total);
            }

            $count_cf++;
        }
    }

    // Simpan jika ada gejala yang cocok
    if ($count_cf > 0) {
        $hasil_diagnosa[$kode_penyakit] = [
            'penyakit' => $data['nama'],
            'nilai_cf' => round($cf_total, 4),
            'solusi' => $data['solusi']
        ];
    }
}

// Cari hasil tertinggi
if (!empty($hasil_diagnosa)) {
    uasort($hasil_diagnosa, function ($a, $b) {
        return $b['nilai_cf'] <=> $a['nilai_cf'];
    });

    $hasil_tertinggi = reset($hasil_diagnosa);
    $_SESSION['hasil_diagnosa'] = $hasil_tertinggi;
} else {
    $_SESSION['hasil_diagnosa'] = [
        'penyakit' => 'Tidak ditemukan penyakit yang cocok',
        'nilai_cf' => 0,
        'solusi' => 'Silakan konsultasi ulang dengan memilih gejala yang lebih sesuai.'
    ];
}

header("Location: hasil_diagnosa.php");
exit;
