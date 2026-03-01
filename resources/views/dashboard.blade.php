<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-10 text-left">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight uppercase italic">
                    Selamat Datang di Aplikasi Penilaian Kebersihan Kelas
                </h1>
                <p class="text-gray-500 font-medium">SMKN 1 Maja — Pantau dan kelola kondisi kebersihan sekolah secara real-time.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10 text-left">
                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-8 rounded-3xl shadow-xl shadow-blue-200 text-white relative overflow-hidden">
                    <div class="flex justify-between items-center relative z-10">
                        <div>
                            <p class="text-blue-100 text-sm font-bold uppercase tracking-widest">Total Kelas Terdaftar</p>
                            <h2 class="text-6xl font-black mt-2">{{ $totalKelas ?? 0 }}</h2>
                        </div>
                        <div class="bg-white/20 p-4 rounded-2xl shadow-inner">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 p-8 rounded-3xl shadow-xl shadow-emerald-200 text-white relative overflow-hidden">
                    <div class="flex justify-between items-center relative z-10">
                        <div>
                            <p class="text-emerald-100 text-sm font-bold uppercase tracking-widest">Kelas Dinilai Hari Ini</p>
                            <h2 class="text-6xl font-black mt-2">{{ $kelasDinilai ?? 0 }}</h2>
                        </div>
                        <div class="bg-white/20 p-4 rounded-2xl shadow-inner">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-10 text-left">
                <h3 class="text-xl font-black text-gray-800 mb-6 uppercase tracking-wider flex items-center">
                    <span class="bg-yellow-400 w-2 h-6 rounded-full mr-3"></span> Peringkat Terbersih
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @forelse($top3 ?? [] as $key => $k)
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-full font-black text-xl 
                                {{ $key == 0 ? 'bg-yellow-100 text-yellow-600' : ($key == 1 ? 'bg-gray-100 text-gray-600' : 'bg-orange-100 text-orange-600') }}">
                                {{ $key + 1 }}
                            </div>
                            <div>
                                <h4 class="font-black text-gray-900 uppercase leading-none text-sm">{{ $k->kelas->nama_kelas }}</h4>
                                <p class="text-[11px] text-indigo-600 font-bold mt-2 uppercase tracking-tighter">Skor Rata-rata: {{ number_format($k->total_poin, 1) }}/4.0</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 bg-white p-10 rounded-2xl text-center border-2 border-dashed border-gray-200 shadow-sm">
                            <p class="text-gray-400 italic font-medium uppercase text-xs tracking-widest">Belum ada data penilaian hari ini...</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 text-left mb-10 overflow-hidden">
                <h3 class="text-xl font-bold text-gray-800 mb-8 uppercase tracking-wider">Statistik Visual Kebersihan</h3>
                <div class="h-72">
                    <canvas id="kebersihanChart"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 text-left">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 uppercase tracking-wider flex items-center">
                        <span class="bg-blue-500 w-2 h-6 rounded-full mr-3"></span> Update Penilaian Terbaru
                    </h3>
                    <div class="space-y-4">
                        @forelse($updateTerbaru as $ut)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:bg-white hover:border-blue-200 transition-colors">
                                <div class="flex items-center space-x-4">
                                    <div class="p-2 bg-white rounded-xl shadow-sm border border-gray-50">
                                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <p class="font-black text-gray-900 uppercase text-xs">{{ $ut->kelas->nama_kelas }}</p>
                                </div>
                                <span class="text-xs font-black text-indigo-600 bg-white px-3 py-1 rounded-lg border border-gray-200 shadow-sm">
                                    {{ number_format($k->poin ?? 0, 1) }} Pts
                                </span>
                            </div>
                        @empty
                            <p class="text-gray-400 font-bold text-xs uppercase italic text-center py-10 tracking-widest">Data Kosong</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-gray-900 p-8 rounded-3xl shadow-2xl text-left relative overflow-hidden">
                    <h3 class="text-xl font-bold text-white mb-6 uppercase tracking-wider flex items-center relative z-10">
                        <span class="bg-yellow-400 w-2 h-6 rounded-full mr-3"></span> Keterangan Skor
                    </h3>
                    <div class="grid grid-cols-2 gap-4 relative z-10">
                        <div class="p-4 bg-white/10 rounded-2xl border border-white/5">
                            <p class="text-yellow-400 font-black text-lg">4.0</p>
                            <p class="text-[9px] text-gray-300 font-bold uppercase mt-1 tracking-wider">Sangat Bersih & Wangi</p>
                        </div>
                        <div class="p-4 bg-white/5 rounded-2xl border border-white/5 text-gray-300">
                            <p class="font-black text-lg text-white">3.0</p>
                            <p class="text-[9px] font-bold uppercase mt-1 tracking-wider">Bersih & Rapih</p>
                        </div>
                        <div class="p-4 bg-white/5 rounded-2xl border border-white/5 text-gray-400">
                            <p class="font-black text-lg">2.0</p>
                            <p class="text-[9px] font-bold uppercase mt-1 tracking-wider text-gray-500">Cukup / Ada Debu</p>
                        </div>
                        <div class="p-4 bg-white/5 rounded-2xl border border-white/5 text-red-400">
                            <p class="font-black text-lg">1.0</p>
                            <p class="text-[9px] font-bold uppercase mt-1 tracking-wider">Kotor / Berantakan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('kebersihanChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($labels ?? []) !!}, 
                    datasets: [{
                        label: 'Skor Rata-rata',
                        data: {!! json_encode($skor ?? []) !!},
                        backgroundColor: '#6366f1',
                        borderRadius: 8,
                        barThickness: 35,
                        hoverBackgroundColor: '#4f46e5'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false },
                        tooltip: { backgroundColor: '#111827', titleFont: { size: 12 }, padding: 12 }
                    },
                    scales: {
                        y: {
                            beginAtZero: true, max: 4, ticks: {
                            stepSize: 1, font: { weight: 'bold' }
                            },
                            grid: { color: '#f3f4f6' }
                            },
                        x: {
                            grid: { display: false }, ticks: { font: { weight: 'bold' } }
                            }
                            }
                }
            });
        });
    </script>
</x-app-layout>