<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('wordpress-sites.index') }}" class="text-slate-500 hover:text-indigo-600 mr-3 p-1.5 rounded-lg hover:bg-slate-100 transition" title="Kembali ke Daftar Website">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h2 class="font-bold text-xl text-slate-900 leading-tight">
                {{ __('Tambah Website WordPress') }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto py-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kolom Kiri: Form Koneksi -->
            <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/60 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0 text-indigo-600">
                        <i data-lucide="globe" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Informasi Koneksi WordPress</h3>
                        <p class="mt-1 text-sm text-slate-500 leading-relaxed">
                            Hubungkan website WordPress Anda menggunakan <span class="font-semibold text-slate-700">Application Password</span> agar integrasi berjalan aman.
                        </p>
                    </div>
                </div>

                <form action="{{ route('wordpress-sites.store') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true" class="p-6 sm:p-7 space-y-6">
                    @csrf

                    <!-- Bagian 1: Identitas Website -->
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Identitas Website</h4>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Website / Alias</label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text"
                                           name="name"
                                           id="name"
                                           value="{{ old('name') }}"
                                           class="block w-full pl-10 pr-3.5 py-2.5 rounded-xl border-slate-300 text-slate-900 placeholder:text-slate-400 shadow-2xs focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition"
                                           placeholder="Contoh: Blog Utama"
                                           required>
                                </div>
                                @error('name') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="url" class="block text-sm font-semibold text-slate-700 mb-1.5">URL Website</label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                        <i data-lucide="link" class="w-4 h-4"></i>
                                    </div>
                                    <input type="url"
                                           name="url"
                                           id="url"
                                           value="{{ old('url') }}"
                                           class="block w-full pl-10 pr-3.5 py-2.5 rounded-xl border-slate-300 text-slate-900 placeholder:text-slate-400 shadow-2xs focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition"
                                           placeholder="https://domain-anda.com"
                                           required>
                                </div>
                                <p class="mt-1.5 text-xs text-slate-500">Wajib diawali http:// atau https://</p>
                                @error('url') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 2: Kredensial REST API -->
                    <div class="space-y-4 pt-5 border-t border-slate-100">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Kredensial REST API</h4>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="wp_username" class="block text-sm font-semibold text-slate-700 mb-1.5">Username WordPress</label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                        <i data-lucide="user" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text"
                                           name="wp_username"
                                           id="wp_username"
                                           value="{{ old('wp_username') }}"
                                           class="block w-full pl-10 pr-3.5 py-2.5 rounded-xl border-slate-300 text-slate-900 placeholder:text-slate-400 shadow-2xs focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition"
                                           placeholder="Contoh: admin"
                                           required>
                                </div>
                                @error('wp_username') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div x-data="{ showWpPassword: false }">
                                <label for="wp_app_password" class="block text-sm font-semibold text-slate-700 mb-1.5">Application Password</label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                        <i data-lucide="key-round" class="w-4 h-4"></i>
                                    </div>
                                    <input :type="showWpPassword ? 'text' : 'password'"
                                           name="wp_app_password"
                                           id="wp_app_password"
                                           class="block w-full pl-10 pr-10 py-2.5 rounded-xl border-slate-300 text-slate-900 placeholder:text-slate-400 font-mono shadow-2xs focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition"
                                           placeholder="xxxx xxxx xxxx xxxx"
                                           required>
                                    <button type="button"
                                            @click="showWpPassword = !showWpPassword"
                                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-indigo-600 focus:outline-none cursor-pointer transition"
                                            title="Lihat / Sembunyikan Password">
                                        <i data-lucide="eye" class="h-4 w-4" x-show="!showWpPassword"></i>
                                        <i data-lucide="eye-off" class="h-4 w-4" x-show="showWpPassword" style="display: none;"></i>
                                    </button>
                                </div>
                                @error('wp_app_password') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-100">
                        <a href="{{ route('wordpress-sites.index') }}" class="bg-white py-2.5 px-4 border border-slate-300 rounded-xl shadow-2xs text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                            Batal
                        </a>
                        <button type="submit"
                                :disabled="submitting"
                                :class="submitting ? 'opacity-75 cursor-wait' : 'hover:bg-indigo-700 cursor-pointer'"
                                class="inline-flex items-center justify-center py-2.5 px-5 border border-transparent shadow-sm text-sm font-semibold rounded-xl text-white bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                            <svg x-show="submitting" style="display: none;" class="animate-spin -ml-0.5 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span x-text="submitting ? 'Menghubungkan...' : 'Simpan & Uji Koneksi'">Simpan & Uji Koneksi</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Kolom Kanan: Panduan Singkat -->
            <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/60 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200/80 flex items-center justify-center shrink-0 text-slate-700">
                        <i data-lucide="book-open" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Cara Membuat Application Password</h3>
                        <p class="text-xs text-slate-500">Ikuti 3 langkah berikut di dashboard WordPress Anda.</p>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <ol class="space-y-4">
                        <li class="flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Buka Menu Profil WordPress</p>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                    Login ke <span class="font-medium text-slate-700">wp-admin</span> website Anda, lalu masuk ke menu <span class="font-medium text-slate-700">Users &gt; Profile</span>.
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Buat Application Password Baru</p>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                    Gulir ke bagian paling bawah pada kolom <span class="font-medium text-slate-700">Application Passwords</span>, isi nama aplikasi (misal: <span class="font-medium text-slate-700">BSW Generator</span>), lalu klik <span class="font-medium text-slate-700">Add New Application Password</span>.
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Salin & Tempel Kredensial</p>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                    Salin kode sandi yang muncul (format <span class="font-mono text-slate-700">xxxx xxxx xxxx xxxx</span>) dan tempelkan pada kolom Application Password di samping.
                                </p>
                            </div>
                        </li>
                    </ol>

                    <div class="pt-4 border-t border-slate-100 space-y-2.5 text-xs text-slate-500 leading-relaxed">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <p>Kata sandi aplikasi disimpan dalam kondisi terenkripsi dan tidak menggunakan password login utama wp-admin Anda.</p>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="server" class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5"></i>
                            <p>Pastikan endpoint WordPress REST API tidak diblokir oleh plugin keamanan atau firewall server.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
