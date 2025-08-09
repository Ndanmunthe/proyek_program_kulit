<?php
session_start();
echo "Session ID: " . session_id() . "<br>";
require 'dbconnection/koneksi.php'; // Hubungkan dengan database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role']; // Ambil pilihan role dari form

    // Cek username dan role di database
    $stmt = $conn->prepare("SELECT * FROM tabel_akun WHERE username = ? AND role = ?");
    $stmt->execute([$username, $role]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $stored_password = $user['password'];

        // Cek apakah password sudah di-hash atau tidak
        if (password_verify($password, $stored_password) || $password === $stored_password) {
            // Simpan data user ke session
            $_SESSION['id_akun'] = $user['id_akun'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

            // Redirect berdasarkan role
            if ($role == "admin") {
                header("Location: admin/index.php");
            } elseif ($role == "pasien") {
                header("Location: pasien/index.php");
            }
            exit;
        }
    }
    echo "<script>alert('Username, Password, atau Role salah!');</script>";
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pakar ADHD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #f0f8ff;
            font-family: 'Inter', sans-serif;
        }
        .header {
            background: linear-gradient(90deg, purple);
        }
        .card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .button {
            transition: transform 0.3s ease;
        }
        .button:hover {
            transform: scale(1.05);
        }
        .role-option input {
            display: none;
        }
        .role-option label {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8f5e9;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        .role-option input:checked + label {
            background: purple;
            color: white;
            border-color: purple;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center items-center">

    <!-- Navbar -->
    <nav class="header text-white py-3 shadow-md w-full fixed top-0">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center">
                <img src="assets/gambar/logo1.jpeg" alt="Logo" class="w-12 h-12 mr-3">
                <h1 class="text-xl font-bold">RSIA CICIK PADANG</h1>
            </div>
            <div>
                <a href="index.php" class="text-white px-4 hover:underline">Home</a>
            </div>
        </div>
    </nav>

    <!-- Login Form -->
    <div class="card mt-20">
        <h2 class="text-2xl font-bold mb-4 text-gray-700">Login</h2>
        
        <form action="" method="POST">
            <!-- Username Input -->
            <div class="mb-4">
                <label for="username" class="block text-left font-medium text-gray-700">Username</label>
                <input type="text" name="username" id="username" required
                       class="w-full mt-1 p-2 border rounded-md focus:ring focus:ring-purple-300">
            </div>

            <!-- Password Input -->
            <div class="mb-4">
                <label for="password" class="block text-left font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" required
                       class="w-full mt-1 p-2 border rounded-md focus:ring focus:ring-purple-300">
            </div>

            <!-- Pilihan Role -->
            <div class="mb-4 text-left">
                <label class="block font-medium text-gray-700 mb-2">Masuk sebagai:</label>
                <div class="flex gap-4">
                    <div class="role-option">
                        <input type="radio" name="role" value="admin" id="admin" required>
                        <label for="admin">Admin</label>
                    </div>
                    <div class="role-option">
                        <input type="radio" name="role" value="pasien" id="pasien" required>
                        <label for="pasien">Pasien</label>
                    </div>
                </div>
            </div>

            <!-- Login Button -->
            <button type="submit"
                class="button w-full bg-purple-600 text-white font-medium px-6 py-3 rounded-lg shadow-md hover:bg-purple-700">
                Masuk
            </button>
        </form>

        <!-- Link ke Register -->
        <p class="mt-4 text-gray-600 text-sm">
            Belum punya akun? <a href="register.php" class="text-purple-600 font-bold hover:underline">Daftar</a>
        </p>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-50 py-3 mt-10 w-full">
        <div class="container mx-auto text-center">
            <p class="text-gray-600 text-sm">&copy; 2025 RSJ HB SAANIN PADANG. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
