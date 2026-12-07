<x-guest-layout>
    <div class="mb-8">
        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 border border-indigo-100 shadow-sm">
            <i data-lucide="shield-check" class="w-6 h-6"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Atur Password Baru</h2>
        <p class="text-sm text-gray-500 mt-2 leading-relaxed">
            Silakan buat kata sandi baru untuk akun <strong>BSW GENERATOR</strong> Anda.
        </p>
    </div>

    <!-- Error Alerts -->
    @if ($errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl flex items-start shadow-sm">
            <i data-lucide="alert-circle" class="w-5 h-5 mr-3 text-rose-600 shrink-0 mt-0.5"></i>
            <div>
                <strong class="font-bold block text-sm">Terjadi Kesalahan:</strong>
                <ul class="mt-1 list-disc list-inside text-sm font-medium space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
            <div class="mt-2 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="mail" class="h-5 w-5 text-gray-400"></i>
                </div>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email', $request->email) }}" 
                       required 
                       autofocus 
                       readonly
                       class="block w-full pl-10 pr-3 py-2.5 sm:text-sm border-gray-300 rounded-lg bg-gray-50 text-gray-600 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <p class="text-[11px] text-gray-400 mt-1">Alamat email akun yang diverifikasi dari tautan reset.</p>
        </div>

        <!-- Password Baru with Toggle -->
        <div x-data="{ showNewPassword: false }">
            <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
            <div class="mt-2 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="lock" class="h-5 w-5 text-gray-400"></i>
                </div>
                <input id="password" 
                       :type="showNewPassword ? 'text' : 'password'" 
                       name="password" 
                       required 
                       autocomplete="new-password" 
                       placeholder="Minimal 8 karakter"
                       class="block w-full pl-10 pr-10 py-2.5 sm:text-sm border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                <button type="button" 
                        @click="showNewPassword = !showNewPassword" 
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-indigo-600 focus:outline-none cursor-pointer"
                        title="Lihat / Sembunyikan Password">
                    <i data-lucide="eye" class="h-5 w-5" x-show="!showNewPassword"></i>
                    <i data-lucide="eye-off" class="h-5 w-5" x-show="showNewPassword" style="display: none;"></i>
                </button>
            </div>
        </div>

        <!-- Confirm Password with Toggle -->
        <div x-data="{ showConfirmPassword: false }">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
            <div class="mt-2 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="check-check" class="h-5 w-5 text-gray-400"></i>
                </div>
                <input id="password_confirmation" 
                       :type="showConfirmPassword ? 'text' : 'password'" 
                       name="password_confirmation" 
                       required 
                       autocomplete="new-password" 
                       placeholder="Ulangi password baru"
                       class="block w-full pl-10 pr-10 py-2.5 sm:text-sm border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                <button type="button" 
                        @click="showConfirmPassword = !showConfirmPassword" 
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-indigo-600 focus:outline-none cursor-pointer"
                        title="Lihat / Sembunyikan Password">
                    <i data-lucide="eye" class="h-5 w-5" x-show="!showConfirmPassword"></i>
                    <i data-lucide="eye-off" class="h-5 w-5" x-show="showConfirmPassword" style="display: none;"></i>
                </button>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                Simpan Password Baru & Masuk
            </button>
        </div>

        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 transition">
                <i data-lucide="arrow-left" class="w-4 h-4 mr-1.5"></i> Batal, Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>
