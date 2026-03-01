<x-app-layout>
    <x-slot name="header">
        <div class="py-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Manajemen Kelas') }}
            </h2>
            <p class="text-sm text-gray-500 italic">Kelola daftar kelas dan wali kelas SMKN 1 Maja.</p>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 mb-8">
                <h3 class="text-xs font-bold text-gray-400 mb-4 uppercase tracking-widest">Tambah Kelas Baru</h3>
                <form action="{{ route('kelas.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <input type="text" name="nama_kelas" placeholder="Nama Kelas" 
                        class="bg-gray-50 border-none rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500/20 transition-all placeholder-gray-400 font-medium" required>
                    
                    <input type="text" name="jurusan" placeholder="Jurusan" 
                        class="bg-gray-50 border-none rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500/20 transition-all placeholder-gray-400 font-medium" required>

                    <input type="text" name="wali_kelas" placeholder="Wali Kelas" 
                        class="bg-gray-50 border-none rounded-2xl p-4 text-sm focus:ring-2 focus:ring-blue-500/20 transition-all placeholder-gray-400 font-medium" required>
                    
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl px-6 py-4 transition-all shadow-lg shadow-blue-500/20 active:scale-95">
                        Simpan Data
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest w-20 text-center">No</th>
                            <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Nama Kelas</th>
                            <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Jurusan</th>
                            <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Wali Kelas</th>
                            <th class="p-5 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($data_kelas as $k)
                        <tr class="hover:bg-gray-50/30 transition-colors group">
                            <td class="p-5 text-sm text-center font-bold text-gray-300 group-hover:text-gray-500">{{ $loop->iteration }}</td>
                            <td class="p-5 text-sm font-extrabold text-gray-700 uppercase">{{ $k->nama_kelas }}</td>
                            <td class="p-5">
                                <span class="bg-blue-50 text-blue-600 px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-tighter">
                                    {{ $k->jurusan }}
                                </span>
                            </td>
                            <td class="p-5 text-sm text-gray-600 font-medium">
                                {{ $k->wali_kelas ?? 'Belum Diatur' }}
                            </td>
                            
                            <td class="p-5">
                                <div class="flex justify-center items-center gap-4">
                                    <a href="{{ route('kelas.edit', $k->id) }}" class="text-blue-500 hover:text-blue-700 text-[11px] font-black uppercase tracking-widest transition-all">
                                        Edit
                                    </a>
                                    
                                    <span class="text-gray-200">|</span>

                                    <form action="{{ route('kelas.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600 text-[11px] font-black uppercase tracking-widest transition-all">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-16 text-center text-gray-400 text-sm font-medium italic">
                                Belum ada data kelas, silakan tambah di atas.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>