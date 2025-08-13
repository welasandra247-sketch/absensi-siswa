@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Dashboard</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-gray-700">Jumlah Siswa</h3>
            <p class="text-3xl font-bold text-blue-600">{{ $jumlahSiswa }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-gray-700">Hadir Hari Ini</h3>
            <p class="text-3xl font-bold text-green-600">{{ $hadirHariIni }}</p>
        </div>
    </div>

    {{-- Grafik Kehadiran --}}
    <div class="mt-6 bg-white p-6 rounded-xl shadow">
        <h3 class="text-lg font-semibold mb-4">Grafik Kehadiran Bulanan</h3>
        <canvas id="attendanceChart"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('attendanceChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Juli', 'Agustus', 'September'],
        datasets: [{
            label: 'Jumlah Kehadiran',
            data: [82, 90, 78],
            backgroundColor: 'rgba(59, 130, 246, 0.5)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1
        }]
    },
});
</script>
@endpush
