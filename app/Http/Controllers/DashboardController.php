<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
public function index()
{
$totalKelas = Kelas::count();

$kelasDinilai = Penilaian::whereHas('kelas')
->whereMonth('tanggal', Carbon::now()->month)
->whereYear('tanggal', Carbon::now()->year)
->distinct('kelas_id')
->count();

$top3 = Penilaian::whereHas('kelas')
->with('kelas')
->whereMonth('tanggal', Carbon::now()->month)
->whereYear('tanggal', Carbon::now()->year)
->selectRaw('kelas_id, AVG(poin) as total_poin')
->groupBy('kelas_id')
->orderByDesc('total_poin')
->take(3)
->get();

$statistik = Penilaian::whereHas('kelas')
->with('kelas')
->whereMonth('tanggal', Carbon::now()->month)
->whereYear('tanggal', Carbon::now()->year)
->selectRaw('kelas_id, AVG(poin) as total_poin')
->groupBy('kelas_id')
->get();

$labels = $statistik->map(fn($item) => $item->kelas->nama_kelas);
$skor = $statistik->pluck('total_poin');

$updateTerbaru = Penilaian::whereHas('kelas')
->with('kelas')
->latest('tanggal')
->take(5)
->get();

return view('dashboard', compact('totalKelas', 'kelasDinilai', 'top3', 'labels', 'skor', 'updateTerbaru'));
}
}