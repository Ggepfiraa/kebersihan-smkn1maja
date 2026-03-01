<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-black text-gray-900 uppercase italic">Rekap Laporan</h1>
                <div class="flex gap-2">
                    <div class="flex gap-2">
                <a href="{{ route('laporan.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-xs font-black uppercase transition">
                PDF
                </a>
    
                <a href="{{ route('laporan.excel') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-xs font-black uppercase transition">
                Excel
                </a>
            </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow-sm mb-8 border border-gray-100">
                <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-wrap gap-4">
                    <div class="flex flex-col">
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-1 ml-2">Pilih Bulan</label>
                        <input type="month" name="bulan" value="{{ request('bulan') }}" 
                               class="rounded-xl border-gray-200 font-bold text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div class="flex flex-col">
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-1 ml-2">Pilih Kelas</label>
                        <select name="kelas_id" class="rounded-xl border-gray-200 font-bold text-sm uppercase focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Semua Kelas</option>
                            @foreach($listKelas as $kls)
                                <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>
                                    {{ $kls->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2.5 rounded-xl font-black uppercase text-xs tracking-widest shadow-lg shadow-indigo-100 transition-all">
                            Cari Data
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">No</th>
                            <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">Tanggal Penilaian</th>
                            <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400">Nama Kelas</th>
                            <th class="px-6 py-4 text-[10px] font-black uppercase text-gray-400 text-center">Skor Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($laporan as $index => $lp)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 text-sm font-bold text-gray-300">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-gray-700">
                                {{ \Carbon\Carbon::parse($lp->tanggal)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-black uppercase italic text-indigo-900">
                                {{ $lp->kelas->nama_kelas }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block bg-indigo-50 text-indigo-600 px-4 py-1.5 rounded-xl font-black text-sm border border-indigo-100">
                                    {{ number_format($lp->poin, 1) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-gray-300 font-black uppercase text-xs tracking-[0.2em]">Data Tidak Ditemukan</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>