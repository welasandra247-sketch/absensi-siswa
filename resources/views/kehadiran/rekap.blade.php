<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Rekap Kehadiran Bulanan</h2>
    </x-slot>

    <div class="py-6 px-4">
        <div class="mb-4">
            <form method="GET" class="inline-flex gap-2">
                <label for="month">Bulan:</label>
                <input type="month" name="month" id="month" value="{{ $month }}">
                <button class="bg-indigo-600 text-black px-3 py-1 rounded">Tampilkan</button>
            </form>
        </div>

        @foreach($rekap as $tanggal => $items)
            <div class="bg-white shadow rounded mb-4 p-4">
                <h3 class="font-semibold">{{ $tanggal }}</h3>
                <ul class="mt-2">
                    @foreach($items as $item)
                        <li>
                            {{ $item->siswa->nama }} - <strong>{{ $item->keterangan }}</strong>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</x-app-layout>
