<x-guest-layout>
    <div class="mb-8">
        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 border border-indigo-100 shadow-sm">
            <i data-lucide="key-round" class="w-6 h-6"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Lupa Password?</h2>
        <p class="text-sm text-gray-500 mt-2 leading-relaxed">
            Tidak masalah! Masukkan alamat email akun <strong>BSW GENERATOR</strong> Anda di bawah. Kami akan mengirimkan tautan resmi untuk mengatur ulang kata sandi Anda.
        </p>
    </div>

    <!-- Alert Sukses Link Terkirim -->
    @if(session('status'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-start shadow-sm">
            <i data-lucide="check-circle" class="w-5 h-5 mr-3 text-emerald-600 shrink-0 mt-0.5"></i>
            <div class="text-sm font-medium leading-relaxed">
                {{ session('status') }}
            </div>
        </div>
    @endif

    <!-- Alert Error Jika Akun Tidak Terdaftar atau Input Error -->
    @if($errors->has('email'))
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl flex items-start shadow-sm">
            <i data-lucide="alert-circle" class="w-5 h-5 mr-3 text-rose-600 shrink-0 mt-0.5"></i>
            <div>
                <strong class="font-bold block text-sm">Pemberitahuan:</strong>
                <span class="text-sm font-medium">{{ $errors->first('email') }}</span>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email Terdaftar</label>
            <div class="mt-2 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="mail" class="h-5 w-5 text-gray-400"></i>
                </div>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus 
                       class="block w-full pl-10 pr-3 py-2.5 sm:text-sm border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" 
                       placeholder="nama@email.com">
            </div>
        </div>

        <div>
            <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                <i data-lucide="send" class="w-4 h-4 mr-2"></i>
                Kirim Tautan Reset Password
            </button>
        </div>

        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 transition">
                <i data-lucide="arrow-left" class="w-4 h-4 mr-1.5"></i> Kembali ke Halaman Login
            </a>
        </div>
    </form>
</x-guest-layout>
