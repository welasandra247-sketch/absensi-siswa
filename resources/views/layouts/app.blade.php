<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Kehadiran Siswa') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col">
        <!-- Topbar -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-lg font-semibold text-gray-800">Sistem Kehadiran Siswa</h1>
                <div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:underline">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        <div class="flex flex-1">
            <!-- Sidebar -->
            <aside class="w-64 bg-white shadow-md p-4 hidden md:block">
                <nav class="space-y-2">
                    <a href="{{ route('dashboard') }}" class="block px-2 py-1 hover:bg-gray-200 rounded">Dashboard</a>
                    <a href="{{ route('siswa.index') }}" class="block px-2 py-1 hover:bg-gray-200 rounded">Data Siswa</a>
                    <a href="{{ route('kehadiran.index') }}" class="block px-2 py-1 hover:bg-gray-200 rounded">Data Kehadiran</a>
                    <a href="{{ route('rekap.index') }}" class="block px-2 py-1 hover:bg-gray-200 rounded">Rekap Kehadiran</a>
                    <a href="{{ route('grafik.index') }}" class="block px-2 py-1 hover:bg-gray-200 rounded">Grafik</a>
                    <a href="{{ route('laporan.index') }}" class="block px-2 py-1 hover:bg-gray-200 rounded">Laporan PDF</a>
                    <a href="{{ route('wa-gateway.index') }}" class="block px-2 py-1 hover:bg-gray-200 rounded">Pengaturan WA Gateway</a>
                </nav>
            </aside>

            <!-- Content -->
            <main class="flex-1 p-6">
                {{ $header ?? '' }}
                <div class="mt-4">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
