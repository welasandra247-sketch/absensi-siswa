<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Grafik Kehadiran Per Hari Per Kelas
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @foreach($dataGrafik as $grafik)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                    <h3 class="text-lg font-bold mb-4">Kelas {{ $grafik['kelas'] }}</h3>
                    <canvas id="chart-{{ $grafik['kelas'] }}" height="100"></canvas>
                </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        @foreach($dataGrafik as $grafik)
            new Chart(document.getElementById('chart-{{ $grafik['kelas'] }}'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($grafik['labels']) !!},
                    datasets: [{
                        label: 'Jumlah Kehadiran',
                        data: {!! json_encode($grafik['values']) !!},
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    }
                }
            });
        @endforeach
    </script>
</x-app-layout>
