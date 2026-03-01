<?php

namespace App\Exports;

use App\Models\Penilaian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * Mengambil data dari database
    */
    public function collection()
    {
        return Penilaian::with('kelas')->whereHas('kelas')->get();
    }

    /**
    * Menentukan Judul Kolom di Excel
    */
    public function headings(): array
    {
        return [
            'No',
            'Tanggal Penilaian',
            'Nama Kelas',
            'Skor Poin',
        ];
    }

    /**
    * Memetakan data ke kolom yang sesuai
    */
    public function map($lp): array
    {
        static $no = 1;
        return [
            $no++,
            $lp->tanggal,
            $lp->kelas->nama_kelas,
            $lp->poin,
        ];
    }
}