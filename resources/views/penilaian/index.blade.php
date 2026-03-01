<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8">
                <h2 class="text-3xl font-black text-gray-800 uppercase italic">Tugas Penilaian Hari Ini</h2>
                <p class="text-gray-500 font-medium">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>

            <div class="mb-10">
                <h3 class="text-xs font-bold text-red-500 uppercase tracking-widest mb-4 flex items-center">
                    <span class="flex h-2 w-2 rounded-full bg-red-500 mr-2 animate-pulse"></span> Belum Dinilai
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($semuaKelas->where('status_nilai', false) as $k)
                    <a href="{{ route('penilaian.create', $k->id) }}" class="group bg-white p-6 rounded-3xl shadow-sm border-2 border-dashed border-gray-200 hover:border-indigo-500 hover:bg-indigo-50 transition-all">
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="font-black text-gray-800 uppercase">{{ $k->nama_kelas }}</h4>
                                <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $k->jurusan }}</p>
                            </div>
                            <div class="bg-indigo-600 text-white p-2 rounded-xl group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="text-xs font-bold text-emerald-500 uppercase tracking-widest mb-4 flex items-center">
                    <span class="flex h-2 w-2 rounded-full bg-emerald-500 mr-2"></span> Selesai
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 opacity-75">
                    @foreach($semuaKelas->where('status_nilai', true) as $k)
                    <div class="bg-gray-100 p-4 rounded-2xl border border-gray-200 flex justify-between items-center">
                        <span class="font-bold text-gray-600 uppercase text-sm">{{ $k->nama_kelas }}</span>
                        <span class="text-[10px] bg-white px-2 py-1 rounded-lg text-emerald-600 font-black">{{ $k->poin }} PTS</span>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>