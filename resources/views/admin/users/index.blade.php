<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-sm">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 tracking-tight">
                            Manajemen Akun Pengguna
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500">Kelola akun terdaftar, pantau kepemilikan website WordPress, dan atur hak akses pengguna</p>
                    </div>
                </div>
            </div>

            <!-- Add User Button -->
            <button type="button" 
                    onclick="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'create-user-modal' }))"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah User Baru</span>
            </button>
        </div>
    </x-slot>

    <!-- Session Feedback Alert -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-3">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-3">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    <!-- 3 Quick Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-7">
        <!-- Card 1: Total Users -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pengguna</p>
                    <p class="text-2xl font-black text-slate-900 mt-1">{{ number_format($totalUsers) }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Terdaftar di platform</p>
                </div>
                <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: Total Connected Sites -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Website WP</p>
                    <p class="text-2xl font-black text-slate-900 mt-1">{{ number_format($totalSites) }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Dihubungkan oleh pengguna</p>
                </div>
                <div class="w-11 h-11 bg-cyan-50 text-cyan-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 3: Role Distribution -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Distribusi Role</p>
                    <div class="flex items-center gap-3 mt-1.5">
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded-md border border-rose-200">
                            🛡️ {{ $adminCount }} Admin
                        </span>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-200">
                            👤 {{ $userCount }} User
                        </span>
                    </div>
                </div>
                <div class="w-11 h-11 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Realtime Live Search Box (No Filter Button) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs mb-6">
        <div class="relative w-full">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" 
                   id="userLiveSearchInput" 
                   value="{{ $search }}" 
                   autocomplete="off"
                   placeholder="Ketik nama pengguna atau email..." 
                   class="w-full pl-10 pr-10 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 bg-slate-50 focus:bg-white transition-all">
            
            <!-- Clear Button (✕) -->
            <button type="button" 
                    id="clearUserSearchBtn" 
                    onclick="clearLiveSearch()" 
                    class="{{ empty($search) ? 'hidden' : '' }} absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer"
                    title="Hapus pencarian">
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>

            <!-- Loading Spinner Indicator (appears while fetching via AJAX) -->
            <span id="userSearchSpinner" class="hidden absolute right-3 top-1/2 -translate-y-1/2">
                <span class="animate-spin inline-block w-4 h-4 border-2 border-indigo-600 border-t-transparent rounded-full"></span>
            </span>
        </div>
    </div>

    <!-- Users Table Card Wrapper (Updated dynamically via AJAX) -->
    <div id="usersTableWrapper" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="table" class="w-4 h-4 text-slate-400"></i>
                <span>Daftar Pengguna Platform ({{ $users->total() }})</span>
            </h3>
            <span class="text-xs text-slate-400">Pencarian otomatis aktif saat mengetik</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs font-bold text-slate-500 uppercase bg-slate-50/80 border-b border-slate-100">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Pengguna</th>
                        <th scope="col" class="px-5 py-3.5">Email (Username Paten)</th>
                        <th scope="col" class="px-5 py-3.5 text-center">Website WordPress Terhubung</th>
                        <th scope="col" class="px-5 py-3.5 text-center">Artikel AI</th>
                        <th scope="col" class="px-5 py-3.5 text-center">Role</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Bergabung</th>
                        <th scope="col" class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100" id="usersTableBody">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/70 transition-colors user-row-item" 
                            data-search="{{ strtolower($user->name . ' ' . $user->email) }}">
                            <!-- Nama & Inisial -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 truncate">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-400">ID: #{{ $user->id }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Email (Paten / Read-only) -->
                            <td class="px-5 py-4">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-mono font-medium bg-slate-100 text-slate-700 border border-slate-200" title="Username unik dan paten (tidak dapat diubah)">
                                    <i data-lucide="lock" class="w-3 h-3 text-slate-400 shrink-0"></i>
                                    <span>{{ $user->email }}</span>
                                </div>
                            </td>

                            <!-- Akun WP Terhubung -->
                            <td class="px-5 py-4 text-center">
                                @if($user->wordpressSites->count() > 0)
                                    <button type="button" 
                                            onclick="openUserSitesModal({{ json_encode($user->name) }}, {{ json_encode($user->email) }}, {{ json_encode($user->wordpressSites) }})"
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-cyan-50 hover:bg-cyan-100 text-cyan-800 border border-cyan-200 transition-colors">
                                        <i data-lucide="globe" class="w-3.5 h-3.5 text-cyan-600"></i>
                                        <span>{{ $user->wordpressSites->count() }} Website WP</span>
                                        <i data-lucide="eye" class="w-3 h-3 text-cyan-500 ml-0.5"></i>
                                    </button>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-400">
                                        Belum Ada Web
                                    </span>
                                @endif
                            </td>

                            <!-- Artikel AI Dibuat -->
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-bold bg-violet-50 text-violet-800 border border-violet-200">
                                    <i data-lucide="file-text" class="w-3 h-3 text-violet-500"></i>
                                    <span>{{ $user->articles_count ?? 0 }} Artikel</span>
                                </span>
                            </td>

                            <!-- Role -->
                            <td class="px-5 py-4 text-center">
                                @if($user->hasRole('admin'))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i data-lucide="shield" class="w-3 h-3 text-rose-500"></i> Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        <i data-lucide="user" class="w-3 h-3 text-indigo-500"></i> User
                                    </span>
                                @endif
                            </td>

                            <!-- Terdaftar -->
                            <td class="px-5 py-4 text-right text-xs text-slate-500 font-medium">
                                <div>{{ $user->created_at->format('d M Y') }}</div>
                                <div class="text-[11px] text-slate-400">{{ $user->created_at->diffForHumans() }}</div>
                            </td>

                            <!-- Aksi -->
                            <td class="px-5 py-4 text-center">
                                @if($user->id !== auth()->id())
                                    <button type="button" 
                                            onclick="confirmDeleteUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}')"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition-colors"
                                            title="Hapus Akun Pengguna">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        <span>Hapus</span>
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400 italic font-medium">(Akun Anda)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <i data-lucide="users" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                <p class="font-medium text-slate-600">Tidak ada pengguna yang cocok dengan kriteria pencarian.</p>
                                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian lain.</p>
                            </td>
                        </tr>
                    @endforelse

                    <!-- Client-side Fallback Empty Row (hidden by default) -->
                    <tr id="clientEmptyRow" style="display: none;">
                        <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                            <i data-lucide="users" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-medium text-slate-600">Tidak ada pengguna yang cocok dengan ketikan pencarian Anda.</p>
                            <p class="text-xs text-slate-400 mt-1">Hasil pencarian lokal di halaman ini tidak menemukan kecocokan.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modal 1: Tambah User Baru -->
    <x-modal name="create-user-modal" :show="$errors->userCreation->isNotEmpty()" focusable>
        <form method="POST" action="{{ route('admin.users.store') }}" class="p-6">
            @csrf
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i data-lucide="user-plus" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Tambah Akun Pengguna Baru</h3>
                        <p class="text-xs text-slate-500">Email yang didaftarkan akan menjadi username paten</p>
                    </div>
                </div>
                <button type="button" x-on:click="$dispatch('close')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Nama Lengkap -->
            <div class="mb-4">
                <x-input-label for="name" :value="__('Nama Lengkap')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full text-sm" :value="old('name')" required autofocus placeholder="Contoh: Budi Pratama" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email (Username Paten) -->
            <div class="mb-4">
                <x-input-label for="email" :value="__('Alamat Email (Username Paten)')" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full text-sm" :value="old('email')" required placeholder="budi@example.com" />
                <p class="text-[11px] text-slate-400 mt-1 flex items-center gap-1">
                    <i data-lucide="info" class="w-3.5 h-3.5"></i>
                    Email ini bersifat permanen dan tidak dapat diubah setelah akun dibuat.
                </p>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-6">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full text-sm" required placeholder="Minimal 8 karakter" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Modal Action Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-md transition-colors flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Pengguna</span>
                </button>
            </div>
        </form>
    </x-modal>

    <!-- Modal 2: Rincian Situs WordPress User (Inspect User Sites) -->
    <x-modal name="view-user-sites-modal" focusable>
        <div class="p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center">
                        <i data-lucide="globe" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900" id="modalUserSitesTitle">Situs WordPress Terhubung</h3>
                        <p class="text-xs text-slate-500" id="modalUserSitesSubtitle"></p>
                    </div>
                </div>
                <button type="button" x-on:click="$dispatch('close')" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div id="modalUserSitesList" class="space-y-3 max-h-96 overflow-y-auto pr-1">
                <!-- Populated via JavaScript -->
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100 mt-5">
                <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </x-modal>

    <!-- Modal 3: Konfirmasi Hapus User -->
    <x-modal name="delete-user-confirm-modal" focusable>
        <form id="deleteUserForm" method="POST" action="" class="p-6">
            @csrf
            @method('DELETE')
            
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>

            <div class="text-center mb-6">
                <h3 class="text-lg font-bold text-slate-900">Hapus Akun Pengguna?</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Anda akan menghapus akun <strong id="deleteUserName" class="text-slate-800"></strong> (<span id="deleteUserEmail" class="font-mono text-slate-600"></span>).
                </p>
                <p class="text-[11px] text-rose-600 font-semibold mt-2 bg-rose-50 p-2 rounded-lg inline-block">
                    ⚠️ Seluruh website WordPress dan artikel milik akun ini akan ikut terhapus secara permanen.
                </p>
            </div>

            <div class="flex items-center justify-center gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                    Batalkan
                </button>
                <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md transition-colors flex items-center gap-1.5">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Ya, Hapus Permanen</span>
                </button>
            </div>
        </form>
    </x-modal>

    <!-- Script for Delete Modal and Inspect Sites Modal -->
    <script>
        function confirmDeleteUser(userId, userName, userEmail) {
            const form = document.getElementById('deleteUserForm');
            form.action = `/admin/users/${userId}`;
            document.getElementById('deleteUserName').textContent = userName;
            document.getElementById('deleteUserEmail').textContent = userEmail;
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-user-confirm-modal' }));
        }

        function openUserSitesModal(userName, userEmail, sites) {
            document.getElementById('modalUserSitesTitle').textContent = `Situs WordPress: ${userName}`;
            document.getElementById('modalUserSitesSubtitle').textContent = `Email: ${userEmail} (${sites.length} Website)`;

            const listContainer = document.getElementById('modalUserSitesList');
            listContainer.innerHTML = '';

            if (sites.length === 0) {
                listContainer.innerHTML = '<p class="text-xs text-slate-400 text-center py-4">Pengguna ini belum menghubungkan website WordPress.</p>';
            } else {
                sites.forEach(site => {
                    const statusBadge = site.status === 'active' 
                        ? '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">🟢 Aktif</span>'
                        : '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">🟡 Error</span>';

                    const item = document.createElement('div');
                    item.className = 'p-3 rounded-xl border border-slate-200 bg-slate-50/60 flex items-center justify-between gap-3';
                    item.innerHTML = `
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">${site.name}</p>
                            <a href="${site.url}" target="_blank" rel="noreferrer" class="text-[11px] text-indigo-600 hover:underline truncate block">
                                ${site.url}
                            </a>
                            <p class="text-[10px] text-slate-400 mt-0.5">Username WP: <strong>${site.wp_username}</strong></p>
                        </div>
                        <div class="shrink-0 text-right">
                            ${statusBadge}
                        </div>
                    `;
                    listContainer.appendChild(item);
                });
            }

            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'view-user-sites-modal' }));
        }

        // ==========================================
        // Live Realtime Auto-Filter Engine
        // ==========================================
        let userSearchDebounceTimer = null;
        const liveSearchInput = document.getElementById('userLiveSearchInput');
        const clearBtn = document.getElementById('clearUserSearchBtn');
        const searchSpinner = document.getElementById('userSearchSpinner');

        if (liveSearchInput) {
            liveSearchInput.addEventListener('input', function() {
                const keyword = this.value.trim();

                // Toggle Clear Button
                if (clearBtn) {
                    if (keyword.length > 0) {
                        clearBtn.classList.remove('hidden');
                    } else {
                        clearBtn.classList.add('hidden');
                    }
                }

                // 1. Instant Client-Side Filter on current DOM rows
                filterRowsInstant(keyword.toLowerCase());

                // 2. Debounced Server-side Query (350ms) to sync pagination & complete database results
                clearTimeout(userSearchDebounceTimer);
                userSearchDebounceTimer = setTimeout(() => {
                    fetchFilteredUsers(keyword);
                }, 350);
            });
        }

        function filterRowsInstant(keyword) {
            const rows = document.querySelectorAll('.user-row-item');
            let hasVisible = false;

            rows.forEach(row => {
                const searchData = row.getAttribute('data-search') || row.innerText.toLowerCase();
                if (keyword === '' || searchData.includes(keyword)) {
                    row.style.display = '';
                    hasVisible = true;
                } else {
                    row.style.display = 'none';
                }
            });

            const emptyRow = document.getElementById('clientEmptyRow');
            if (emptyRow) {
                emptyRow.style.display = (!hasVisible && keyword !== '') ? '' : 'none';
            }
        }

        async function fetchFilteredUsers(keyword) {
            if (searchSpinner) searchSpinner.classList.remove('hidden');
            if (clearBtn) clearBtn.classList.add('hidden');

            const url = new URL("{{ route('admin.users.index') }}", window.location.origin);
            if (keyword) {
                url.searchParams.set('search', keyword);
            }

            try {
                const response = await fetch(url.toString(), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                if (response.ok) {
                    const htmlText = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(htmlText, 'text/html');
                    const newTableWrapper = doc.getElementById('usersTableWrapper');

                    if (newTableWrapper) {
                        document.getElementById('usersTableWrapper').innerHTML = newTableWrapper.innerHTML;
                        if (window.lucide) lucide.createIcons();
                    }

                    // Update browser address bar without page reload
                    window.history.replaceState({}, '', url.toString());
                }
            } catch (err) {
                console.error('Failed to live search users:', err);
            } finally {
                if (searchSpinner) searchSpinner.classList.add('hidden');
                if (clearBtn && liveSearchInput && liveSearchInput.value.length > 0) {
                    clearBtn.classList.remove('hidden');
                }
            }
        }

        function clearLiveSearch() {
            if (liveSearchInput) {
                liveSearchInput.value = '';
                liveSearchInput.focus();
                if (clearBtn) clearBtn.classList.add('hidden');
                filterRowsInstant('');
                fetchFilteredUsers('');
            }
        }
    </script>
</x-app-layout>

