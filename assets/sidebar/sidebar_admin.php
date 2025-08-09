
<!-- Sidebar -->
<aside class="w-64 bg-purple-700 min-h-screen text-white fixed top-0 left-0 shadow-lg">
    <div class="p-6 flex flex-col items-center">
        <!-- Logo -->
        <img src="../assets/gambar/logo1.jpeg" alt="Logo" class="w-20 h-20 mb-2">
        <h1 class="text-xl font-bold text-center">RSIA CICIK PADANG</h1>
    </div>

    <!-- Menu Sidebar -->
    <nav class="mt-5">
        <ul>
            <li class="hover:bg-purple-800">
                <a href="index.php" class="flex items-center px-6 py-3">
                    <span class="mr-3">🏠</span> Dashboard
                </a>
            </li>
            <li class="hover:bg-purple-800">
                <a href="../admin/daftar_pengguna.php" class="flex items-center px-6 py-3">
                    <span class="mr-3">👥</span> Daftar Pengguna
                </a>
            </li>
            <li class="hover:bg-purple-800">
                <a href="../admin/penyakit.php" class="flex items-center px-6 py-3">
                    <span class="mr-3">🩺</span> Penyakit
                </a>
            </li>
            <li class="hover:bg-purple-800">
                <a href="../admin/gejala.php" class="flex items-center px-6 py-3">
                    <span class="mr-3">⚕️</span> Gejala
                </a>
            </li>
            <li class="hover:bg-purple-800">
                <a href="../admin/relasi.php" class="flex items-center px-6 py-3">
                    <span class="mr-3">🔗</span> Relasi
                </a>
            </li>
            <li class="hover:bg-purple-800">
                <a href="../admin/cf_user.php" class="flex items-center px-6 py-3">
                    <span class="mr-3">📊</span> CF User
                </a>
            </li>
            <li class="hover:bg-purple-800">
                <a href="../admin/rekam_medis.php" class="flex items-center px-6 py-3">
                    <span class="mr-3">📁</span> Rekam Medis
                </a>
            </li>
        </ul>
    </nav>

    <!-- Logout -->
    <div class="absolute bottom-5 left-0 w-full">
        <a href="../logout.php" class="block text-center bg-red-600 hover:bg-red-700 px-6 py-3">
            🔓 Logout
        </a>
    </div>
</aside>
