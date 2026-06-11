<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Kelulusan Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .metric-card { transition: all 0.3s ease; border: none; }
        .metric-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="bg-light py-4">
    <div class="container">
        
        <div class="text-center mb-4">
            <span class="badge bg-primary px-3 py-2 mb-2">Analisis Kelulusan Mahasiswa</span>
            <h1 class="fw-black text-dark">Hasil Deteksi Hubungan IPK & SKS Lulus</h1>
        </div>

        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3 text-secondary">Kesimpulan Korelasi:</h5>
                
                @php
                    $kesimpulan = "";
                    $warnaAlert = "";
                    if ($r > 0.3) {
                        $kesimpulan = "Terdapat korelasi positif yang cukup kuat antara IPK dan SKS Lulus. Artinya, mahasiswa dengan nilai tinggi cenderung bergerak cepat mengambil SKS. Diperkirakan angkatan ini akan lebih banyak <strong>LULUS DULUAN (Cepat)</strong>.";
                        $warnaAlert = "alert-success";
                    } elseif ($r < -0.3) {
                        $kesimpulan = "Terdapat korelasi negatif yang aneh. Mahasiswa kesulitan menyeimbangkan IPK dan beban studi. Diperkirakan angkatan ini akan lebih banyak <strong>LULUS BELAKANGAN (Terlambat)</strong>.";
                        $warnaAlert = "alert-danger";
                    } else {
                        $kesimpulan = "Nilai korelasi mendekati netral (sangat tipis). Kecepatan pengambilan SKS mahasiswa stabil dan merata pada umumnya. Diperkirakan angkatan ini akan lebih banyak <strong>LULUS BERSAMA-SAMA (Tepat Waktu)</strong>.";
                        $warnaAlert = "alert-warning";
                    }
                @endphp

                <div class="alert {{ $warnaAlert }} border-0 p-3 mb-0">
                    {!! $kesimpulan !!} <br>
                    (Nilai Korelasi Pearson: <strong>{{ $r }}</strong>)
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card metric-card h-100 shadow-sm text-center">
                    <div class="card-body d-flex flex-column justify-content-center p-4">
                        <h6 class="text-uppercase text-muted fw-bold mb-2">Skor Korelasi (r)</h6>
                        <h1 class="display-2 fw-bold text-dark">{{ $r }}</h1>
                        <p class="small text-muted mt-2">Makin dekat ke 1 = Lulus Duluan<br>Makin dekat ke 0 = Lulus Bersama<br>Makin dekat ke -1 = Lulus Belakangan</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card metric-card h-100 shadow-sm">
                    <div class="card-body p-4">
                        <h6 class="text-uppercase text-muted fw-bold mb-3">Detektor Batas Wajar SKS (IQR)</h6>
                        <div class="p-3 bg-light rounded mb-3">
                            <span class="text-muted d-block small">Batas Normal Kelompok SKS Lulus:</span>
                            <h4 class="fw-bold text-dark">{{ $lowerBound }} - {{ $upperBound }} SKS</h4>
                        </div>
                        <p class="small text-muted mb-2">Data Mahasiswa Anomali/Outlier (Di luar batas):</p>
                        <div class="border rounded p-2 bg-white" style="max-height: 100px; overflow-y: auto;">
                            @forelse($outliers as $out)
                                <div class="text-danger small mb-1">
                                    <strong>MHS-{{ $out->id }}</strong> | IPK: {{ $out->ipk }} | SKS Lulus: {{ $out->sks_lulus }}
                                </div>
                            @empty
                                <div class="text-success small mb-1">Semua sebaran SKS normal, tidak ada anomali.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-dark text-white fw-bold py-3">
                Grafik Sebaran Mahasiswa (Scatter Plot Chart)
            </div>
            <div class="card-body p-4" style="height: 400px;">
                <canvas id="scatterChart"></canvas>
            </div>
        </div>

    </div>

<script>
    // Memasukkan data dari Laravel ke Javascript Chart.js
    const points = [
        @if(isset($dataset) && !$dataset->isEmpty())
            @foreach($dataset as $data)
                { x: {{ $data->ipk ?? 0 }}, y: {{ $data->sks_lulus ?? 0 }}, id: "MHS-{{ $data->id }}" },
            @endforeach
        @endif
    ];

    const ctx = document.getElementById('scatterChart').getContext('2d');
    new Chart(ctx, {
        type: 'scatter',
        data: {
            datasets: [{
                label: 'Posisi Mahasiswa',
                data: points,
                backgroundColor: function(context) {
                    const val = context.dataset.data[context.dataIndex];
                    if (!val) return '#3b82f6';
                    
                    // Menggunakan nilai default aman jika variabel dari controller belum terkirim sempurna
                    const upper = {{ $upperBound ?? 150 }};
                    const lower = {{ $lowerBound ?? 0 }};
                    
                    if (val.y > upper) return '#10b981'; // Hijau jika di atas batas
                    if (val.y < lower) return '#ef4444'; // Merah jika di bawah batas
                    return '#3b82f6'; // Biru jika normal
                },
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { 
                    title: { display: true, text: 'IPK Mahasiswa' }, 
                    min: 0, 
                    max: 4 
                },
                y: { 
                    title: { display: true, text: 'Jumlah SKS Lulus' }, 
                    min: 0, 
                    max: 160 
                }
            }
        }
    });
</script>
</body>
</html>