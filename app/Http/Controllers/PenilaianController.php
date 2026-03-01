<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PenilaianController extends Controller
{
    /**
     * Tampilkan halaman daftar kelas.
     */
    public function index()
    {
        $semuaKelas = Kelas::all()->map(function ($kelas) {
            $penilaianHariIni = Penilaian::where('kelas_id', $kelas->id)
                ->whereDate('tanggal', today())
                ->first();

            $kelas->status_nilai = $penilaianHariIni ? true : false;
            $kelas->poin_hari_ini = $penilaianHariIni ? $penilaianHariIni->poin : 0;
            
            return $kelas;
        });

        return view('penilaian.index', compact('semuaKelas'));
    }

    /**
     * Membuka halaman form detail.
     */
    public function create($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('penilaian.create', compact('kelas'));
    }

    /**
     * Menyimpan data penilaian baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'poin'     => 'required|integer|between:1,4',
            'foto'     => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        // 2. Simpan file foto
        $path = $request->file('foto')->store('bukti-kebersihan', 'public');

        // 3. Simpan ke database
        Penilaian::updateOrCreate(
            [
                'kelas_id' => $request->kelas_id,
                'tanggal'  => today(), 
            ],
            [
                'poin'        => $request->poin, // Pastikan input 'poin' ada di form blade lo!
                'bukti_foto'  => $path,
                'keterangan'  => $request->keterangan,
            ]
        );

        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'poin' => 'required|integer|min:1|max:4',
        ]);

        $penilaian = Penilaian::where('kelas_id', $id)
            ->whereDate('tanggal', today())
            ->firstOrFail();

        $penilaian->update(['poin' => $request->poin]);

        return back()->with('success', 'Poin diperbarui!');
    }
}