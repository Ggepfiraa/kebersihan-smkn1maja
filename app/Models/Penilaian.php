<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'penilaians';

    // Kolom yang boleh diisi (WAJIB SINKRON DENGAN CONTROLLER)
    protected $fillable = [
        'kelas_id',
        'poin',          // Ganti dari skor_kebersihan
        'tanggal',       // Ganti dari tanggal_input
        'bukti_foto',    // Tambahkan ini biar foto bisa kesimpan
        'keterangan'     // Tambahkan ini juga
    ];

    /**
     * Relasi ke model Kelas
     * Biar bisa manggil: $penilaian->kelas->nama_kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}