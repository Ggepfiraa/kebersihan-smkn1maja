<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
   public function run(): void
{
    // 1. Matikan pengecekan Foreign Key
    \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

    // 2. Kosongin tabel biar gak dobel
    \App\Models\Penilaian::truncate();
    \App\Models\Kelas::truncate();

    // 3. Nyalain lagi pengecekannya
    \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

    // 4. Masukin data kelas lo
    $k1 = \App\Models\Kelas::create(['nama_kelas' => 'XII RPL 1', 'jurusan' => 'RPL', 'poin' => 0]);
    $k2 = \App\Models\Kelas::create(['nama_kelas' => 'XII RPL 2', 'jurusan' => 'RPL', 'poin' => 0]);
    $k3 = \App\Models\Kelas::create(['nama_kelas' => 'XII TAV 1', 'jurusan' => 'TAV', 'poin' => 0]);
    $k4 = \App\Models\Kelas::create(['nama_kelas' => 'XII TKJ 1', 'jurusan' => 'TKJ', 'poin' => 0]);
    $k5 = \App\Models\Kelas::create(['nama_kelas' => 'XII TKJ 2', 'jurusan' => 'TKJ', 'poin' => 0]);

    // 5. Masukin data penilaian biar grafik muncul
    \App\Models\Penilaian::create(['kelas_id' => $k1->id, 'skor_kebersihan' => 4, 'tanggal_input' => now()]);
    \App\Models\Penilaian::create(['kelas_id' => $k2->id, 'skor_kebersihan' => 3, 'tanggal_input' => now()]);
    \App\Models\Penilaian::create(['kelas_id' => $k3->id, 'skor_kebersihan' => 2, 'tanggal_input' => now()]);
    \App\Models\Penilaian::create(['kelas_id' => $k4->id, 'skor_kebersihan' => 4, 'tanggal_input' => now()]);
    \App\Models\Penilaian::create(['kelas_id' => $k5->id, 'skor_kebersihan' => 1, 'tanggal_input' => now()]);
}
}