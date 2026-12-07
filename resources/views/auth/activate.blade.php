<x-guest-layout>
    <div class="mb-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 border border-indigo-200/60 rounded-full text-xs font-semibold text-indigo-700 mb-3">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-indigo-600"></i>
            <span>Verifikasi Lisensi Internal</span>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Aktivasi Akun Tim</h2>
        <p class="text-sm text-gray-500 mt-1.5 leading-relaxed">
            Masukkan kode aktivasi dari Super Admin internal untuk mengaktifkan seluruh fitur otomasi dan pengelolaan website.
        </p>
    </div>

    {{-- Info Pengguna Saat Ini --}}
    <div class="mb-5 p-3.5 bg-slate-50 border border-slate-200/80 rounded-xl flex items-center justify-between">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-9 h-9 rounded-lg bg-indigo-600 text-white font-bold text-sm flex items-center justify-center flex-shrink-0 shadow-sm shadow-indigo-200">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="text-xs font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-gray-500 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-100 text-indigo-700 uppercase tracking-wide">
            Karyawan
        </span>
    </div>

    @if($isRevoked)
        <div class="mb-5 p-4 bg-rose-50 border border-rose-200/80 rounded-xl flex items-start gap-3">
            <div class="p-1.5 bg-rose-100 text-rose-600 rounded-lg flex-shrink-0">
                <i data-lucide="shield-alert" class="w-5 h-5"></i>
            </div>
            <div class="text-xs">
                <h4 class="font-bold text-rose-900">Akses Internal Dinonaktifkan</h4>
                <p class="text-rose-700 mt-0.5 leading-relaxed">
                    Akses akun Anda sebelumnya telah dicabut oleh Super Admin. Silakan masukkan kode aktivasi baru yang valid untuk melanjutkan pekerjaan.
                </p>
            </div>
        </div>
    @elseif($isExpired ?? false)
        <div class="mb-5 p-4 bg-amber-50 border border-amber-200/80 rounded-xl flex items-start gap-3">
            <div class="p-1.5 bg-amber-100 text-amber-600 rounded-lg flex-shrink-0">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
            <div class="text-xs">
                <h4 class="font-bold text-amber-900">Masa Berlaku Kode Aktivasi Habis</h4>
                <p class="text-amber-700 mt-0.5 leading-relaxed">
                    Kode aktivasi Anda (<span class="font-mono font-semibold">{{ $expiredCode->code }}</span>) telah kedaluwarsa pada {{ $expiredCode->expires_at->format('d M Y') }}. Silakan masukkan kode aktivasi baru dari Super Admin.
                </p>
            </div>
        </div>
    @endif

    <!-- Session Status / Errors -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('activation.submit') }}" class="space-y-5">
        @csrf

        <!-- Kode Aktivasi -->
        <div>
            <label for="code" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                Kode Aktivasi Internal
            </label>
            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i data-lucide="key" class="h-4 w-4 text-indigo-500"></i>
                </div>
                <input id="code" 
                       type="text" 
                       name="code" 
                       value="{{ old('code') }}" 
                       required 
                       autofocus 
                       autocomplete="off" 
                       placeholder="GAP-XXXX-XXXX"
                       oninput="this.value = this.value.toUpperCase()"
                       class="block w-full pl-10 pr-4 py-3 text-sm font-mono tracking-widest uppercase border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 bg-white" />
            </div>
            <x-input-error :messages="$errors->get('code')" class="mt-2 text-xs" />
            <p class="text-[11px] text-gray-400 mt-1.5">
                Contoh: <code class="font-mono text-indigo-600">GAP-8X2K-91LA</code> (diberikan oleh Super Admin).
            </p>
        </div>

        <!-- Tombol Submit -->
        <button type="submit" 
                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 cursor-pointer">
            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            <span>Verifikasi & Aktifkan Fitur</span>
        </button>
    </form>

    <!-- Logout Option -->
    <div class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
        <span>Bukan akun Anda?</span>
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="font-semibold text-indigo-600 hover:text-indigo-800 transition inline-flex items-center gap-1 cursor-pointer">
                <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                <span>Keluar dari Akun</span>
            </button>
        </form>
    </div>
</x-guest-layout>
