<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Daftar Kehadiran</h2>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="px-4 py-2 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center">
            <div>
                <a href="{{ route('kehadiran.create') }}"
                   class="inline-block bg-green-600 text-black px-4 py-2 rounded">+ Input Kehadiran</a>
            </div>
        </div>

        <div class="overflow-x-auto bg-white shadow rounded">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">No</th>
                        <th class="px-4 py-2 text-left">Nama</th>
                        <th class="px-4 py-2 text-left">NIS</th>
                        <th class="px-4 py-2 text-left">Kelas</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kehadiran as $item)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2">{{ $item->siswa->nama ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $item->siswa->nis ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $item->siswa->kelas ?? '-' }}</td>
                            <td class="px-4 py-2">{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                            <td class="px-4 py-2">
                                @if($item->keterangan === 'Hadir')
                                    <span class="text-green-600 font-semibold">Hadir</span>
                                @elseif($item->keterangan === 'Izin')
                                    <span class="text-yellow-600 font-semibold">Izin</span>
                                @elseif($item->keterangan === 'Sakit')
                                    <span class="text-blue-600 font-semibold">Sakit</span>
                                @else
                                    <span class="text-red-600 font-semibold">Alpa</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center">Belum ada data kehadiran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $kehadiran->links() }}
        </div>
    </div>
</x-app-layout>
