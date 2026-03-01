<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan sudah install dompdf
use App\Exports\LaporanExport; // Pastikan nanti buat file Export ini
use Maatwebsite\Excel\Facades\Excel; // Pastikan sudah install laravel-excel

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Mulai query dengan relasi kelas
        $query = Penilaian::with('kelas')->whereHas('kelas');

        // 2. Logika Filter Bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', date('m', strtotime($request->bulan)))
                  ->whereYear('tanggal', date('Y', strtotime($request->bulan)));
        }

        // 3. Logika Filter Kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // 4. Ambil data hasil filter
        $laporan = $query->latest('tanggal')->get();
        
        // 5. Ambil semua kelas untuk dropdown filter
        $listKelas = Kelas::all();

        return view('laporan', compact('laporan', 'listKelas'));
    }

    // Fungsi untuk Cetak PDF
    public function exportPdf(Request $request)
    {
        $query = Penilaian::with('kelas')->whereHas('kelas');

        // Filter tetap berlaku saat download
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', date('m', strtotime($request->bulan)))
                  ->whereYear('tanggal', date('Y', strtotime($request->bulan)));
        }
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $laporan = $query->get();
        
        // Memanggil view khusus PDF
        $pdf = Pdf::loadView('laporan_pdf', compact('laporan'));
        return $pdf->download('laporan-kebersihan-' . now()->format('Y-m-d') . '.pdf');
    }

    // Fungsi untuk Export Excel
    public function exportExcel()
    {
        return Excel::download(new LaporanExport, 'laporan-kebersihan.xlsx');
    }
}