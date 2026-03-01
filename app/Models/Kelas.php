<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas', 
        'jurusan', 
        'wali_kelas'
    ];

    /**
     * Relasi ke tabel Penilaian
     * Ini biar Dashboard bisa nampilin nama kelas di grafik
     */
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'kelas_id');
    }
}