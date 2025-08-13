<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Grafik Kehadiran Per Hari
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow">
        <canvas id="grafikHarian"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('grafikHarian').getContext('2d');
        new Chart(ctx, {
            type: 'bar', // Bisa diganti 'line'
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Jumlah Hadir',
                    data: @json($jumlah),
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</x-app-layout>
