<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    // 1. TAMPILAN TABEL
    public function index()
    {
        $data_kelas = Kelas::latest()->get();
        return view('kelas_index', compact('data_kelas'));
    }

    // 2. SIMPAN DATA BARU (Sudah ada Jurusan)
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'jurusan'    => 'required', // Sekarang wajib diisi
            'wali_kelas' => 'required',
        ]);

        // Sekarang kita bisa pakai $request->all() karena kolom 'jurusan' sudah ada di database
        Kelas::create($request->all()); 

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambah!');
    }

    // 3. FORM EDIT
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('kelas_edit', compact('kelas'));
    }

    // 4. SIMPAN PERUBAHAN (Sudah ada Jurusan)
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'jurusan'    => 'required',
            'wali_kelas' => 'required',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->all());

        return redirect()->route('kelas.index')->with('success', 'Data berhasil diupdate!');
    }

    // 5. HAPUS DATA
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->back()->with('success', 'Kelas berhasil dihapus!');
    }
}