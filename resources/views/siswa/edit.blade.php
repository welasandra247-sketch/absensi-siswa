<x-app-layout>
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Data Siswa</h1>

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nama">Nama</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $siswa->nama) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            {{-- NIS --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nis">NIS</label>
                <input type="text" name="nis" id="nis" value="{{ old('nis', $siswa->nis) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            {{-- Kelas --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="kelas">Kelas</label>
                <input type="text" name="kelas" id="kelas" value="{{ old('kelas', $siswa->kelas) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            {{-- RFID UID --}}
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="rfid_uid">RFID UID</label>
                <input type="text" name="rfid_uid" id="rfid_uid" value="{{ old('rfid_uid', $siswa->rfid_uid) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-between">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Update
                </button>
                <a href="{{ route('siswa.index') }}"
                    class="text-sm text-gray-600 hover:underline">Kembali ke daftar siswa</a>
            </div>
        </form>
    </div>
</x-app-layout>
