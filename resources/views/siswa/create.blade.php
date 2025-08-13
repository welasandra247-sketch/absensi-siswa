<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-semibold mb-4">Tambah Data Siswa</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('siswa.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-1">Nama</label>
                <input type="text" name="nama" class="w-full border px-4 py-2" required>
            </div>

            <div>
                <label class="block mb-1">NIS</label>
                <input type="text" name="nis" class="w-full border px-4 py-2" required>
            </div>

            <div>
                <label class="block mb-1">Kelas</label>
                <input type="text" name="kelas" class="w-full border px-4 py-2" required>
            </div>

            <div>
                <label class="block mb-1">RFID UID</label>
                <input type="text" name="rfid_uid" class="w-full border px-4 py-2" required>
            </div>

            <div>
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Simpan
                </button>
                <a href="{{ route('siswa.index') }}" class="ml-2 text-blue-500 hover:underline">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
