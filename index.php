<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosa Penyakit Kulit Wajah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #f0f8ff;
            font-family: 'Inter', sans-serif;
        }
        .header {
            background: linear-gradient(90deg,purple);
        }
        .button {
            transition: transform 0.3s ease;
        }
        .button:hover {
            transform: scale(1.05);
        }
        .content-container {
            position: relative;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .right-content img {
            width: 57%;
            height: 110%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 37rem;
            z-index: -1;
        }
        .left-content {
            position: relative;
            width: 50%;
            background: rgba(255, 255, 255, 0.9);
            padding: 2rem;
            border-radius: 10px;
            right: 15rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="header text-white py-2 shadow-md">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center">
                <img src="assets/gambar/logo1.jpeg" alt="Logo" class="w-12 h-12 mr-3">
                <h1 class="text-xl font-bold">RSIA CICIK PADANG</h1>
            </div>
            <div>
                <a href="index.php" class="text-white px-4 hover:underline">Home</a>
                <a href="login.php" class="text-white px-4 hover:underline">Login</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto content-container">
        <div class="right-content">
            <img src="assets/gambar/rsia3.jpg" alt="Ilustrasi ADHD">
        </div>

        <!-- Left Section (Text) -->
        <div class="left-content">
            <h2 class="text-2xl font-bold mb-4">Penyakit Kulit Wajah</h2>
            <p class="text-gray-700 mb-4">Gangguan pada lapisan kulit yang muncul di area wajah dan dapat memengaruhi penampilan, kenyamanan, serta kepercayaan diri seseorang.</p>
            <p class="text-gray-700">Menjaga kesehatan kulit wajah penting karena kulit wajah merupakan bagian tubuh yang paling sering terpapar lingkungan. Kulit yang sehat melindungi dari kuman, polusi, dan sinar UV, serta mencegah timbulnya berbagai masalah seperti jerawat, iritasi, atau penuaan dini. Selain itu, kulit wajah yang terawat juga meningkatkan rasa percaya diri dan menunjang penampilan.</p>
            <a href="login.php" class="button mt-6 inline-block bg-purple-600 text-white font-medium px-6 py-3 rounded-lg shadow-md hover:bg-purple-700">
                AYO DIAGNOSA PENYAKIT KAMU
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-50 py-3 mt-3">
        <div class="container mx-auto text-center">
            <p class="text-gray-600 text-sm">&copy; 2025 RSIA CICIK PADANG. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
