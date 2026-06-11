<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Kelulusan Mahasiswa - Sturges Kontras</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans p-6">

    <div class="max-w-7xl mx-auto space-y-6">
        
        <div class="text-center bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Detektif Data: Menemukan Pola Kelulusan</h1>
            <p class="text-slate-500 mt-1 font-medium">Menganalisis Titik Distribusi Frekuensi Berdasarkan Rumus Sturges</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-3">
            <h3 class="text-lg font-bold text-slate-700">Kesimpulan Detektif Data Hari Ini:</h3>
            <div class="p-4 bg-blue-50 border border-blue-200 text-blue-900 rounded-xl font-semibold text-sm shadow-sm">
                💡 {{ $kesimpulan }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-indigo-700 text-white p-6 rounded-xl shadow-md text-center transform hover:scale-105 transition duration-300">
                <p class="text-xs font-bold tracking-wider uppercase opacity-75">Total Data (N)</p>
                <h2 class="text-5xl font-black my-2">{{ $n }}</h2>
                <p class="text-xs font-medium">Mahasiswa terdata</p>
            </div>
            <div class="bg-slate-700 text-white p-6 rounded-xl shadow-md text-center transform hover:scale-105 transition duration-300">
                <p class="text-xs font-bold tracking-wider uppercase opacity-75">Jangkauan (R)</p>
                <h2 class="text-5xl font-black my-2">{{ $range }}</h2>
                <p class="text-xs font-medium">Xmax - Xmin</p>
            </div>
            <div class="bg-violet-600 text-white p-6 rounded-xl shadow-md text-center transform hover:scale-105 transition duration-300">
                <p class="text-xs font-bold tracking-wider uppercase opacity-75">Banyak Kelas (K)</p>
                <h2 class="text-5xl font-black my-2">{{ $banyakKelas }}</h2>
                <p class="text-xs font-medium">1 + 3.3 log(n)</p>
            </div>
            <div class="bg-teal-600 text-white p-6 rounded-xl shadow-md text-center transform hover:scale-105 transition duration-300">
                <p class="text-xs font-bold tracking-wider uppercase opacity-75">Panjang Kelas (P)</p>
                <h2 class="text-5xl font-black my-2">{{ $panjangKelas }}</h2>
                <p class="text-xs font-medium">Interval per kelas</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 lg:col-span-5">
                <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    📋 Tabel Distribusi Frekuensi
                </h3>
                <div class="overflow-x-auto rounded-xl border border-slate-200 shadow-inner">
                    <table class="w-full text-center border-collapse">
                        <thead>
                            <tr class="bg-slate-800 text-white text-xs uppercase font-bold tracking-wider">
                                <th class="p-4 border-b border-slate-700">Interval SKS</th>
                                <th class="p-4 border-b border-slate-700 bg-indigo-900 text-indigo-200">F (Tepat Waktu)</th>
                                <th class="p-4 border-b border-slate-700 bg-amber-900 text-amber-200">F (Belakangan)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm font-semibold text-slate-700">
                            @foreach($intervals as $row)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-3 border-r bg-slate-50 text-slate-600 font-bold">{{ $row['label'] }}</td>
                                <td class="p-3 border-r bg-indigo-50/50 text-indigo-700 font-extrabold text-lg">{{ $row['tepat_waktu'] }}</td>
                                <td class="p-3 bg-amber-50/50 text-amber-700 font-extrabold text-lg">{{ $row['belakangan'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 lg:col-span-7">
                <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    📈 Grafik Poligon: Pola Titik Kelulusan Kontras
                </h3>
                <div class="h-[400px]">
                    <canvas id="poligonChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <script>
        const labels = [@foreach($intervals as $row) "{{ $row['label'] }}", @endforeach];
        const dataTepatWaktu = [@foreach($intervals as $row) {{ $row['tepat_waktu'] }}, @endforeach];
        const dataBelakangan = [@foreach($intervals as $row) {{ $row['belakangan'] }}, @endforeach];

        const ctx = document.getElementById('poligonChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Lulus Bersama / Duluan (Tepat Waktu)',
                        data: dataTepatWaktu,
                        borderColor: '#4338ca', /* Indigo / Biru Gelap */
                        backgroundColor: 'rgba(67, 56, 202, 0.15)',
                        borderWidth: 4,
                        pointBackgroundColor: '#4338ca',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        tension: 0.25,
                        fill: true
                    },
                    {
                        label: 'Lulus Belakangan',
                        data: dataBelakangan,
                        borderColor: '#b45309', /* Amber / Oranye Tua */
                        backgroundColor: 'rgba(180, 83, 9, 0.15)',
                        borderWidth: 4,
                        pointBackgroundColor: '#b45309',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        tension: 0.25,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'top',
                        labels: { font: { weight: 'bold', size: 12 } }
                    }
                },
                scales: {
                    x: { 
                        grid: { display: false },
                        title: { display: true, text: 'Interval Nilai SKS Kelulusan Mahasiswa', font: { weight: 'bold' } } 
                    },
                    y: { 
                        grid: { color: '#f1f5f9' },
                        title: { display: true, text: 'Frekuensi (Jumlah Orang)', font: { weight: 'bold' } }, 
                        beginAtZero: true 
                    }
                }
            }
        });
    </script>
</body>
</html>