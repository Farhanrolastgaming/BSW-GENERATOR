<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('wordpress-sites.index') }}" class="text-gray-500 hover:text-indigo-600 mr-3">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Website WordPress') }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-lg font-medium text-gray-900">Informasi Koneksi</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Perbarui rincian website Anda. Kosongkan Application Password jika Anda tidak ingin mengubahnya.
                </p>
            </div>
            
            <form action="{{ route('wordpress-sites.update', $wordpressSite) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Website / Alias</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $wordpressSite->name) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                    @error('name') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="url" class="block text-sm font-medium text-gray-700">URL Website</label>
                    <input type="url" name="url" id="url" value="{{ old('url', $wordpressSite->url) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                    @error('url') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="wp_username" class="block text-sm font-medium text-gray-700">Username WordPress</label>
                    <input type="text" name="wp_username" id="wp_username" value="{{ old('wp_username', $wordpressSite->wp_username) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                    @error('wp_username') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                </div>

                <div x-data="{ showWpEditPassword: false }">
                    <label for="wp_app_password" class="block text-sm font-medium text-gray-700">Application Password Baru (Opsional)</label>
                    <div class="relative mt-1">
                        <input :type="showWpEditPassword ? 'text' : 'password'" 
                               name="wp_app_password" 
                               id="wp_app_password" 
                               class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm pr-10" 
                               placeholder="Biarkan kosong jika tidak ingin diubah">
                        <button type="button" 
                                @click="showWpEditPassword = !showWpEditPassword" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-indigo-600 focus:outline-none cursor-pointer"
                                title="Lihat / Sembunyikan Password">
                            <i data-lucide="eye" class="h-4 w-4" x-show="!showWpEditPassword"></i>
                            <i data-lucide="eye-off" class="h-4 w-4" x-show="showWpEditPassword" style="display: none;"></i>
                        </button>
                    </div>
                    @error('wp_app_password') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                    <a href="{{ route('wordpress-sites.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Perbarui & Uji Koneksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
