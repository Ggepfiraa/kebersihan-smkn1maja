<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Edit Data Kelas') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <form action="{{ route('kelas.update', $kelas->id) }}" method="POST" class="flex flex-col gap-6">
                    @csrf
                    @method('PATCH')
                    
                    <div class="flex flex-col gap-2">
                        <label class="text-xs font-bold text-gray-400 uppercase">Nama Kelas</label>
                        <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}" class="bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500/20" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-xs font-bold text-gray-400 uppercase">Jurusan</label>
                        <input type="text" name="jurusan" value="{{ $kelas->jurusan }}" class="bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500/20" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-xs font-bold text-gray-400 uppercase">Wali Kelas</label>
                        <input type="text" name="wali_kelas" value="{{ $kelas->wali_kelas }}" class="bg-gray-50 border-none rounded-xl p-3 focus:ring-2 focus:ring-blue-500/20" required>
                    </div>

                    <div class="flex gap-4 mt-4">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-bold rounded-xl py-3 shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('kelas.index') }}" class="flex-1 bg-gray-100 text-center text-gray-600 font-bold rounded-xl py-3 hover:bg-gray-200 transition-all">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>