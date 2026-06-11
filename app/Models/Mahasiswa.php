<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Menghubungkan ke tabel 'mahasiswa' di database tugasgrafikpert11
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false; // Matikan karena tabelmu tidak punya created_at & updated_at

    protected $fillable = [
        'ipk',
        'kehadiran',
        'sks_lulus',
        'status_kerja',
        'tepat_waktu'
    ];
}