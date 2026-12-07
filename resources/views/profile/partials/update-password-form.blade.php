<section>
    <div class="flex items-center gap-3 pb-5 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shrink-0">
            <i data-lucide="key-round" class="w-5 h-5"></i>
        </div>
        <div>
            <h3 class="text-base font-bold text-slate-900 leading-tight">
                Keamanan & Kata Sandi
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Pastikan akun Anda terlindungi dengan menggunakan kombinasi kata sandi yang kuat dan unik.
            </p>
        </div>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <!-- Current Password with Toggle -->
        <div x-data="{ showCurrent: false }">
            <label for="update_password_current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                Kata Sandi Saat Ini <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                </div>
                <input id="update_password_current_password" 
                       name="current_password" 
                       :type="showCurrent ? 'text' : 'password'" 
                       class="w-full text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-xl pl-10 pr-11 py-2.5 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs transition-all placeholder:text-slate-400" 
                       autocomplete="current-password"
                       placeholder="Masukkan kata sandi lama" />
                <button type="button" 
                        @click="showCurrent = !showCurrent" 
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-indigo-600 focus:outline-none cursor-pointer transition-colors"
                        title="Lihat / Sembunyikan Password">
                    <i data-lucide="eye" class="h-4 w-4" x-show="!showCurrent"></i>
                    <i data-lucide="eye-off" class="h-4 w-4" x-show="showCurrent" style="display: none;"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5 text-xs" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <!-- New Password with Toggle -->
            <div x-data="{ showNew: false }">
                <label for="update_password_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Kata Sandi Baru <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="key" class="w-4 h-4"></i>
                    </div>
                    <input id="update_password_password" 
                           name="password" 
                           :type="showNew ? 'text' : 'password'" 
                           class="w-full text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-xl pl-10 pr-11 py-2.5 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs transition-all placeholder:text-slate-400" 
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter" />
                    <button type="button" 
                            @click="showNew = !showNew" 
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-indigo-600 focus:outline-none cursor-pointer transition-colors"
                            title="Lihat / Sembunyikan Password">
                        <i data-lucide="eye" class="h-4 w-4" x-show="!showNew"></i>
                        <i data-lucide="eye-off" class="h-4 w-4" x-show="showNew" style="display: none;"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5 text-xs" />
            </div>

            <!-- Confirm Password with Toggle -->
            <div x-data="{ showConfirm: false }">
                <label for="update_password_password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="check-check" class="w-4 h-4"></i>
                    </div>
                    <input id="update_password_password_confirmation" 
                           name="password_confirmation" 
                           :type="showConfirm ? 'text' : 'password'" 
                           class="w-full text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-xl pl-10 pr-11 py-2.5 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs transition-all placeholder:text-slate-400" 
                           autocomplete="new-password"
                           placeholder="Ulangi kata sandi baru" />
                    <button type="button" 
                            @click="showConfirm = !showConfirm" 
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-indigo-600 focus:outline-none cursor-pointer transition-colors"
                            title="Lihat / Sembunyikan Password">
                        <i data-lucide="eye" class="h-4 w-4" x-show="!showConfirm"></i>
                        <i data-lucide="eye-off" class="h-4 w-4" x-show="showConfirm" style="display: none;"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5 text-xs" />
            </div>
        </div>

        <!-- Password Tip -->
        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-2.5 text-slate-600 text-[11px] leading-relaxed">
            <i data-lucide="shield-alert" class="w-4 h-4 text-slate-400 shrink-0 mt-0.5"></i>
            <span>Gunakan kombinasi minimal 8 karakter dengan paduan huruf besar, huruf kecil, angka, dan simbol unik agar akun tidak mudah ditembus.</span>
        </div>

        <!-- Submit & Feedback -->
        <div class="flex items-center gap-4 pt-3 border-t border-slate-100">
            <button type="submit" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition-all cursor-pointer">
                <i data-lucide="shield-check" class="w-4 h-4 text-emerald-400"></i>
                <span>Perbarui Kata Sandi</span>
            </button>

            @if (session('status') === 'password-updated')
                <div x-data="{ show: true }"
                     x-show="show"
                     x-transition
                     x-init="setTimeout(() => show = false, 3000)"
                     class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500"></i>
                    <span>Kata sandi berhasil diperbarui!</span>
                </div>
            @endif
        </div>
    </form>
</section>
