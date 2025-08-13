<x-app-layout>
    <h1 class="text-xl font-bold mb-4">Laporan Kehadiran</h1>

    <form method="GET" action="{{ route('laporan.index') }}" class="mb-4 flex gap-2">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="border rounded p-1">

        <select name="status" class="border rounded p-1">
            <option value="">-- Semua Status --</option>
            @foreach($statusList as $status)
                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="bg-blue-500 text-black px-3 py-1 rounded">Filter</button>

        {{-- Tombol Cetak PDF --}}
        <a href="{{ route('laporan.cetakPdf', request()->all()) }}" 
           class="bg-green-500 text-black px-3 py-1 rounded">
            Cetak PDF
        </a>
    </form>

    <table class="w-full border-collapse border">
        <thead>
            <tr class="bg-gray-200">
                <th class="border p-2">Nama</th>
                <th class="border p-2">Tanggal</th>
                <th class="border p-2">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kehadiran as $data)
                <tr>
                    <td class="border p-2">{{ $data->siswa->nama }}</td>
                    <td class="border p-2">{{ $data->tanggal }}</td>
                    <td class="border p-2">{{ $data->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
