<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

if (!session_id()) { @session_start(); }

class GrafikMahasiswaController extends Controller
{
    public function index()
    {
        // Matikan paksa driver session bermasalah
        config(['session.driver' => 'array']);

        $mahasiswa = Mahasiswa::all();
        $n = $mahasiswa->count();

        if ($n === 0) {
            return "Data mahasiswa kosong di database phpMyAdmin kamu!";
        }

        // Ambil nilai SKS Min & Max untuk hitung Jangkauan (R)
        $allSks = $mahasiswa->pluck('sks_lulus')->toArray();
        $xMax = max($allSks);
        $xMin = min($allSks);
        $range = $xMax - $xMin;

        // Rumus Sturges: Banyak Kelas (K) & Panjang Kelas (P)
        $banyakKelas = (int) round(1 + (3.3 * log10($n)));
        $panjangKelas = (int) ceil($range / $banyakKelas);

        // Klasifikasi data ke dalam interval kelas
        $intervals = [];
        $currentMin = $xMin;

        for ($i = 0; $i < $banyakKelas; $i++) {
            $currentMax = $currentMin + $panjangKelas - 1;
            
            // Hitung Frekuensi kelompok Tepat Waktu (Misal IPK >= 3.0) & Belakangan (IPK < 3.0)
            $tepatWaktuCount = $mahasiswa->where('sks_lulus', '>=', $currentMin)
                                         ->where('sks_lulus', '<=', $currentMax)
                                         ->where('ipk', '>=', 3.0)->count();

            $belakanganCount = $mahasiswa->where('sks_lulus', '>=', $currentMin)
                                         ->where('sks_lulus', '<=', $currentMax)
                                         ->where('ipk', '<', 3.0)->count();

            $intervals[] = [
                'label' => "$currentMin - $currentMax",
                'tepat_waktu' => $tepatWaktuCount,
                'belakangan' => $belakanganCount
            ];

            $currentMin = $currentMax + 1;
        }

        // Tentukan pesan kesimpulan dinamis
        $totalTepatWaktu = $mahasiswa->where('ipk', '>=', 3.0)->count();
        $totalBelakangan = $mahasiswa->where('ipk', '<', 3.0)->count();
        
        $kesimpulan = $totalTepatWaktu >= $totalBelakangan 
            ? "Kabar Baik! Pola data menunjukkan mahasiswa cenderung lebih banyak Lulus Bersama / Duluan (Tepat Waktu) dibandingkan lulus belakangan."
            : "Peringatan! Pola data menunjukkan tren mahasiswa cenderung rentan mengalami keterlambatan kelulusan.";

        return view('praktikum_eda', compact('n', 'range', 'banyakKelas', 'panjangKelas', 'intervals', 'kesimpulan'));
    }
}