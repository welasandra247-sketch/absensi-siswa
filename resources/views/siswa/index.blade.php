<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Data Siswa
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('siswa.create') }}" class="bg-blue-600 hover:bg-black-700 text-black font-bold py-2 px-4 rounded mb-4 inline-block">
                + Tambah Siswa
            </a>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="border px-4 py-2">No</th>
                                <th class="border px-4 py-2">Nama</th>
                                <th class="border px-4 py-2">NIS</th>
                                <th class="border px-4 py-2">Kelas</th>
                                <th class="border px-4 py-2">RFID UID</th>
                                <th class="border px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswas as $index => $siswa)
                                <tr>
                                    <td class="border px-4 py-2">{{ $index + 1 }}</td>
                                    <td class="border px-4 py-2">{{ $siswa->nama }}</td>
                                    <td class="border px-4 py-2">{{ $siswa->nis }}</td>
                                    <td class="border px-4 py-2">{{ $siswa->kelas }}</td>
                                    <td class="border px-4 py-2">{{ $siswa->rfid_uid }}</td>
                                    <td class="border px-4 py-2 space-x-2">
                                    <a href="{{ route('siswa.edit', $siswa->id) }}" class="text-orange-500 font-bold hover:text-black-700">
                                       Edit
                                       </a>
                                        <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')"
                                                class="bg-red-600 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">Belum ada data siswa.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
