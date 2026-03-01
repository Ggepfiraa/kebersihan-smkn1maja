<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100">
                
                <div class="text-center mb-8">
                    <span class="text-[10px] bg-indigo-100 text-indigo-600 px-4 py-1 rounded-full font-black uppercase tracking-widest">Form Penilaian</span>
                    <h2 class="text-3xl font-black text-gray-900 mt-2 uppercase">{{ $kelas->nama_kelas }}</h2>
                </div>

                <form action="{{ route('penilaian.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-2">Tanggal</label>
                            <input type="text" value="{{ now()->format('d/m/Y') }}" readonly class="w-full bg-gray-50 border-none rounded-2xl font-bold text-gray-600">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-2">Jam Penilaian</label>
                            <input type="text" value="{{ now()->format('H:i') }} WIB" readonly class="w-full bg-gray-50 border-none rounded-2xl font-bold text-gray-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-2">Bukti Foto Kebersihan</label>
                        <div class="relative group">
                            <input type="file" name="foto" id="foto" class="hidden" accept="image/*" onchange="previewImage(event)" required>
                            <label for="foto" class="flex flex-col items-center justify-center w-full h-48 bg-gray-50 border-2 border-dashed border-gray-200 rounded-[30px] cursor-pointer group-hover:bg-indigo-50 group-hover:border-indigo-200 transition-all overflow-hidden">
                                <img id="img-preview" class="hidden w-full h-full object-cover">
                                <div id="placeholder" class="text-center">
                                    <svg class="w-10 h-10 text-gray-300 mb-2 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812-1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <p class="text-xs font-bold text-gray-400 uppercase">Klik untuk Ambil Foto</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-4">Pilih Skor Kebersihan</label>
                        <div class="grid grid-cols-4 gap-3">
                            @foreach([1, 2, 3, 4] as $p)
                            <label class="relative">
                                <input type="radio" name="poin" value="{{ $p }}" class="peer hidden" required>
                                <div class="flex items-center justify-center py-4 bg-gray-50 rounded-2xl font-black text-gray-400 border-2 border-transparent peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-indigo-200 transition-all cursor-pointer">
                                    {{ $p }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-2">Keterangan / Catatan (Opsional)</label>
                        <textarea name="keterangan" rows="3" placeholder="Contoh: Lantai masih ada debu di pojok belakang..." class="w-full bg-gray-50 border-none rounded-2xl text-sm font-medium focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>

                    <button type="submit" class="w-full py-4 bg-gray-900 text-white rounded-2xl font-black uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-xl shadow-gray-200">
                        Simpan Penilaian
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('img-preview');
                const placeholder = document.getElementById('placeholder');
                output.src = reader.result;
                output.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</x-app-layout>