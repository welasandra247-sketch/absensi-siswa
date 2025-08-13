<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="text-center p-6 bg-white rounded-2xl shadow-xl w-[90%] md:w-2/3 lg:w-1/2">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
            Sistem Informasi Kehadiran Siswa
        </h1>
        <p class="text-lg text-gray-600 mb-6">
            Berbasis RFID dan Terintegrasi WhatsApp Gateway
        </p>
        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
            Login
        </a>
    </div>
</body>
</html>
