<header
    class="w-full bg-white/80 backdrop-blur-md border-b border-gray-100 px-4 sm:px-10 py-3 sticky top-0 z-40 lg:pl-80 transition-all duration-300">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <button id="mobile-menu-button"
                class="lg:hidden w-10 h-10 rounded-xl bg-gray-50 hover:bg-[#0F2B5E]/5 flex items-center justify-center transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5 text-gray-600 group-hover:text-[#0F2B5E] transition-colors" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>

        <div class="flex items-center gap-1 sm:gap-3">


            <div class="hidden sm:block w-px h-6 bg-gray-200 mx-1"></div>

            {{-- <div class="relative dropdown-wrapper">
                <button
                    class="dropdown-toggle relative w-9 h-9 rounded-lg bg-gray-50 hover:bg-[#0F2B5E]/5 flex items-center justify-center transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    <span
                        class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-bold flex items-center justify-center rounded-full ring-2 ring-white">3</span>
                </button>

                <div
                    class="dropdown-menu absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 hidden z-50 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-xs font-semibold text-gray-900 uppercase tracking-wider">Notifikasi</h3>
                        <span class="text-[10px] text-[#0F2B5E] font-medium bg-[#0F2B5E]/5 px-2 py-1 rounded-full">3
                            Baru</span>
                    </div>
                    <div class="max-h-80 overflow-y-auto p-2">
                        <a href="#" class="flex items-start gap-3 p-3 rounded-xl hover:bg-gray-50 transition-all">
                            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center text-[#0F2B5E]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-900">Komentar baru pada berita</p>
                                <p class="text-[10px] text-gray-500">2 menit yang lalu</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div> --}}

            <div class="relative dropdown-wrapper">
                <button
                    class="dropdown-toggle flex items-center gap-3 p-1.5 pl-2 pr-4 rounded-xl hover:bg-gray-50 transition-all">
                    {{-- Avatar Section --}}
                    <div class="relative flex-shrink-0">
                        <div
                            class="w-9 h-9 rounded-lg bg-[#0F2B5E] flex items-center justify-center text-white text-sm font-serif shadow-sm">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div
                            class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-500 rounded-full border-2 border-white">
                        </div>
                    </div>

                    {{-- Text Section (Atas Bawah) --}}
                    <div class="hidden md:flex flex-col items-start leading-tight">
                        <span class="text-xs font-bold text-gray-800">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="text-[10px] text-gray-500 truncate max-w-[120px]">
                            {{ auth()->user()->email }}
                        </span>
                    </div>


                </button>
            </div>
        </div>
    </div>
</header>

<style>
    /* Custom Scrollbar untuk Dropdown */
    .dropdown-menu div::-webkit-scrollbar {
        width: 4px;
    }

    .dropdown-menu div::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }

    /* Animasi Fade In */
    .dropdown-menu.show {
        display: block;
        animation: fadeIn 0.2s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Keyboard Shortcut (⌘K atau Ctrl+K)
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                document.getElementById('main-search').focus();
            }
        });

        // 2. Toggle Dropdowns (Notifikasi & Profil)
        const dropdowns = document.querySelectorAll('.dropdown-wrapper');

        dropdowns.forEach(dropdown => {
            const toggle = dropdown.querySelector('.dropdown-toggle');
            const menu = dropdown.querySelector('.dropdown-menu');

            toggle.addEventListener('click', (e) => {
                e.stopPropagation();
                // Tutup dropdown lain yang sedang terbuka
                closeAllDropdowns();
                menu.classList.toggle('show');
            });
        });

        // 3. Klik di luar untuk menutup dropdown
        document.addEventListener('click', () => closeAllDropdowns());

        function closeAllDropdowns() {
            document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
        }

        // 4. Mobile Menu Button (Logika sidebar Anda di sini)
        const mobileBtn = document.getElementById('mobile-menu-button');
        mobileBtn.addEventListener('click', () => {
            console.log('Buka Sidebar Mobile');
            // Contoh: document.getElementById('sidebar').classList.toggle('-translate-x-full');
        });
    });
</script>
