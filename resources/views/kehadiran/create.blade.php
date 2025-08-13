<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Input Kehadiran Siswa
        </h2>
    </x-slot>

    <div class="py-8 px-6 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-xl mx-auto bg-white dark:bg-gray-800 shadow-md rounded-2xl p-6">
            <form method="POST" action="{{ route('kehadiran.store') }}">
                @csrf

                {{-- Siswa --}}
                <div class="mb-4">
                    <label for="siswa_id" class="block text-gray-700 dark:text-gray-300 font-medium">Nama Siswa</label>
                    <select name="siswa_id" id="siswa_id" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->nis }})
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div class="mb-4">
                    <label for="tanggal" class="block text-gray-700 dark:text-gray-300 font-medium">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm"
                        value="{{ old('tanggal', date('Y-m-d')) }}">
                    @error('tanggal')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Keterangan --}}
                <div class="mb-4">
                    <label for="keterangan" class="block text-gray-700 dark:text-gray-300 font-medium">Keterangan</label>
                    <select name="keterangan" id="keterangan" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm">
                        <option value="">-- Pilih Keterangan --</option>
                        <option value="Hadir" {{ old('keterangan') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="Izin" {{ old('keterangan') == 'Izin' ? 'selected' : '' }}>Izin</option>
                        <option value="Sakit" {{ old('keterangan') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="Alpa" {{ old('keterangan') == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                    </select>
                    @error('keterangan')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>
                <div>
    <label for="status">Status Kehadiran</label>
    <select name="status" id="status" class="form-control">
        <option value="Hadir">Hadir</option>
        <option value="Izin">Izin</option>
        <option value="Sakit">Sakit</option>
        <option value="Alpha">Alpha</option>
    </select>
</div>


                <div class="flex justify-end mt-6">
                    <a href="{{ route('kehadiran.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded mr-2">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
