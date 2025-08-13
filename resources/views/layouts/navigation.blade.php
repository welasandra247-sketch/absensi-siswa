<nav class="bg-gray-100 p-4">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-200">
                Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('kehadiran.index') }}" class="block px-4 py-2 hover:bg-gray-200">
                Input Kehadiran
            </a>
        </li>
<li>
    <a href="{{ route('kehadiran.rekap') }}" class="block px-4 py-2 hover:bg-gray-200">
        Rekap Kehadiran
    </a>
</li>

        {{-- Tambahkan menu lain jika perlu --}}
    </ul>
</nav>
