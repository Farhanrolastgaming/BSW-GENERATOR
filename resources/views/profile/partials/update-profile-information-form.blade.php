<section>
    <div class="flex items-center gap-3 pb-5 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
            <i data-lucide="user" class="w-5 h-5"></i>
        </div>
        <div>
            <h3 class="text-base font-bold text-slate-900 leading-tight">
                Informasi Identitas & Akun
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Perbarui nama tampilan dan alamat email utama Anda untuk masuk ke sistem.
            </p>
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <!-- Name Input -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </div>
                    <input id="name" 
                           name="name" 
                           type="text" 
                           value="{{ old('name', $user->name) }}" 
                           required 
                           autofocus 
                           autocomplete="name"
                           class="w-full text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-xl pl-10 pr-3.5 py-2.5 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs transition-all placeholder:text-slate-400"
                           placeholder="Masukkan nama lengkap" />
                </div>
                <x-input-error class="mt-1.5 text-xs" :messages="$errors->get('name')" />
            </div>

            <!-- Email Input -->
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </div>
                    <input id="email" 
                           name="email" 
                           type="email" 
                           value="{{ old('email', $user->email) }}" 
                           required 
                           autocomplete="username"
                           class="w-full text-xs font-medium text-slate-800 bg-white border border-slate-200 rounded-xl pl-10 pr-3.5 py-2.5 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs transition-all placeholder:text-slate-400"
                           placeholder="nama@domain.com" />
                </div>
                <x-input-error class="mt-1.5 text-xs" :messages="$errors->get('email')" />
            </div>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between text-xs text-amber-800">
                <span class="flex items-center gap-1.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-amber-600 shrink-0"></i>
                    Alamat email Anda belum diverifikasi.
                </span>

                <button form="send-verification" class="font-bold underline text-amber-900 hover:text-amber-700 cursor-pointer">
                    Kirim Ulang Verifikasi
                </button>
            </div>

            @if (session('status') === 'verification-link-sent')
                <p class="font-medium text-xs text-emerald-600 flex items-center gap-1.5">
                    <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                    Tautan verifikasi baru telah berhasil dikirim ke alamat email Anda.
                </p>
            @endif
        @endif

        <!-- Submit & Feedback -->
        <div class="flex items-center gap-4 pt-3 border-t border-slate-100">
            <button type="submit" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm shadow-indigo-500/20 hover:shadow-indigo-500/30 transition-all cursor-pointer">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Simpan Perubahan</span>
            </button>

            @if (session('status') === 'profile-updated')
                <div x-data="{ show: true }"
                     x-show="show"
                     x-transition
                     x-init="setTimeout(() => show = false, 3000)"
                     class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500"></i>
                    <span>Informasi profil berhasil disimpan!</span>
                </div>
            @endif
        </div>
    </form>
</section>
