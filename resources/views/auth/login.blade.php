<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="loginForm" class="space-y-5">
        @csrf
        
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[11px] font-bold uppercase tracking-widest text-gray-500 mb-1" />
            <x-text-input id="email" class="block w-full border-gray-200 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm py-2.5" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-[11px] font-bold uppercase tracking-widest text-gray-500 mb-1" />
            <x-text-input id="password" class="block w-full border-gray-200 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm py-2.5" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between mt-2">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-500 italic">{{ __('Ingat saya') }}</span>
            </label>
            
            <button type="submit" id="btnSubmit" class="bg-yellow-400 border border-yellow-500 text-black px-5 py-2 rounded-lg font-bold text-[10px] uppercase tracking-widest hover:bg-yellow-300 transition-all shadow-sm active:scale-95 font-sans">
                {{ __('Masuk') }}
            </button>
        </div>
    </form>

    <div class="mt-10 pt-6 border-t border-gray-100" x-data="{ open: false }">
        <button @click="open = !open" type="button" class="flex items-center justify-between w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl hover:bg-gray-100 transition-all group">
            <span class="text-[11px] font-bold uppercase tracking-widest text-gray-500">Pilih Akun Cepat</span>
            <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-300" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>

        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             @click.away="open = false" 
             class="mt-3 border border-gray-100 bg-white rounded-xl shadow-xl overflow-hidden divide-y divide-gray-50">
            
            <div @click="quickLogin('admin@gmail.com')" class="p-4 hover:bg-yellow-50 cursor-pointer flex justify-between items-center transition-colors group">
                <span class="font-bold text-xs text-gray-700 uppercase tracking-tight">Gegep Admin</span>
                <span class="text-[9px] font-black bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-md border border-yellow-200 uppercase">Admin</span>
            </div>

            <div @click="quickLogin('guru@gmail.com')" class="p-4 hover:bg-red-50 cursor-pointer flex justify-between items-center transition-colors group">
                <span class="font-bold text-xs text-gray-700 uppercase tracking-tight">Guru Pembina</span>
                <span class="text-[9px] font-black bg-red-100 text-red-700 px-2.5 py-1 rounded-md border border-red-200 uppercase">Petugas</span>
            </div>

            <div @click="quickLogin('osis@gmail.com')" class="p-4 hover:bg-purple-50 cursor-pointer flex justify-between items-center transition-colors group">
                <span class="font-bold text-xs text-gray-700 uppercase tracking-tight">Pengurus OSIS</span>
                <span class="text-[9px] font-black bg-purple-100 text-purple-700 px-2.5 py-1 rounded-md border border-purple-200 uppercase">Petugas</span>
            </div>

            <div @click="quickLogin('siswa@gmail.com')" class="p-4 hover:bg-blue-50 cursor-pointer flex justify-between items-center transition-colors group">
                <span class="font-bold text-xs text-gray-700 uppercase tracking-tight">Siswa Maja</span>
                <span class="text-[9px] font-black bg-blue-100 text-blue-700 px-2.5 py-1 rounded-md border border-blue-200 uppercase">User</span>
            </div>
        </div>
    </div>

    <script>
        function quickLogin(email) {
            // 1. Masukin email & password ke input
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';

            // 2. Klik tombol submit secara otomatis biar CSRF jalan
            setTimeout(() => {
                document.getElementById('btnSubmit').click();
            }, 100);
        }
    </script>
</x-guest-layout>