<aside
    class="fixed inset-y-0 left-0 w-72 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl shadow-[0_0_50px_rgba(0,0,0,0.05)] flex flex-col border-r border-gray-100 dark:border-slate-800 z-[100] transition-all duration-500 ease-in-out -translate-x-full lg:translate-x-0">

    {{-- Brand Header dengan Background Soft --}}
    <div class="px-7 py-9 relative">
        <div class="flex items-center space-x-4 group cursor-pointer">
            <div class="relative flex-shrink-0">
                <div
                    class="w-11 h-11 bg-gradient-to-tr from-[#0F2B5E] via-[#1A3A6E] to-[#254A8E] rounded-2xl flex items-center justify-center shadow-xl shadow-blue-900/20 transform group-hover:rotate-6 transition-transform duration-300">
                    <img src="{{ asset('images/logo-pupr.png') }}" alt="Logo PUPR">
                </div>
                <div
                    class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full shadow-sm animate-pulse">
                </div>
            </div>
            <div class="max-sm:hidden">
                <h1 class="text-xl font-serif font-black text-[#0F2B5E] tracking-tight leading-none">BBWS Cimanuk</h1>
                <p class="text-[10px] text-blue-400 font-bold uppercase tracking-[0.2em] mt-1">Cisanggarung</p>
            </div>
        </div>
    </div>

    {{-- Navigation Area --}}
    <nav class="flex-1 px-4 mt-2 overflow-y-auto custom-scrollbar">
        <div class="space-y-8">
            {{-- General Section --}}
            <div class="space-y-1.5">
                <a href="{{ route('admin.dashboard') }}"
                    class="group flex items-center gap-3.5 px-5 py-3 text-sm rounded-2xl transition-all duration-300
                    {{ request()->routeIs('admin.dashboard')
                        ? 'bg-[#0F2B5E] text-white shadow-lg shadow-blue-900/20 translate-x-1'
                        : 'text-gray-500 hover:text-[#0F2B5E] hover:bg-gray-50' }}">
                    <i data-lucide="layout-dashboard"
                        class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-[#0F2B5E]' }} transition-colors"></i>
                    <span class="font-bold">Dashboard</span>
                </a>
            </div>

            {{-- Content Section --}}
            <div class="space-y-2">
                <h4 class="px-5 text-[10px] font-black text-gray-300 uppercase tracking-[0.3em]">Main Content</h4>

                @php
                    $pubActive = request()->is('admin/publication*');
                    $serviceActive = request()->is('admin/layanan*');
                @endphp

                {{-- Publikasi Dropdown --}}
                <div class="relative">
                    <button type="button" onclick="toggleDropdown('publication-menu', 'publication-arrow')"
                        class="w-full group flex items-center gap-3.5 px-5 py-3 text-sm rounded-2xl transition-all duration-300
                        {{ $pubActive ? 'bg-blue-50 text-[#0F2B5E]' : 'text-gray-500 hover:text-[#0F2B5E] hover:bg-gray-50' }}">
                        <i data-lucide="book-open" class="w-5 h-5 opacity-70"></i>
                        <span class="font-bold">Publikasi</span>
                        <i id="publication-arrow" data-lucide="chevron-right"
                            class="ml-auto w-4 h-4 transition-transform duration-300 {{ $pubActive ? 'rotate-90' : '' }}"></i>
                    </button>
                    <div id="publication-menu"
                        class="ml-9 mt-2 space-y-1 overflow-hidden transition-all duration-300 {{ $pubActive ? 'max-h-40 opacity-100' : 'max-h-0 opacity-0 hidden' }}">
                        @foreach (['Berita' => 'admin.publication.news', 'Galeri Foto' => 'admin.publication.addpicture', 'Galeri Video' => 'admin.publication.addvideo'] as $label => $route)
                            <a href="{{ route($route) }}"
                                class="flex items-center gap-2 px-5 py-2 text-[11px] font-semibold rounded-xl transition {{ request()->routeIs($route) ? 'text-[#0F2B5E] bg-blue-100/50' : 'text-gray-400 hover:text-[#0F2B5E] hover:translate-x-1' }}">
                                <span
                                    class="w-1.5 h-1.5 rounded-full {{ request()->routeIs($route) ? 'bg-blue-600' : 'bg-gray-300' }}"></span>
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Layanan Dropdown --}}
                <div class="relative">
                    <button type="button" onclick="toggleDropdown('layanan-menu', 'layanan-arrow')"
                        class="w-full group flex items-center gap-3.5 px-5 py-3 text-sm rounded-2xl transition-all duration-300
                        {{ $serviceActive ? 'bg-blue-50 text-[#0F2B5E]' : 'text-gray-500 hover:text-[#0F2B5E] hover:bg-gray-50' }}">
                        <i data-lucide="building" class="w-5 h-5 opacity-70"></i>
                        <span class="font-bold">Layanan</span>
                        <i id="layanan-arrow" data-lucide="chevron-right"
                            class="ml-auto w-4 h-4 transition-transform duration-300 {{ $serviceActive ? 'rotate-90' : '' }}"></i>
                    </button>
                    <div id="layanan-menu"
                        class="ml-9 mt-2 space-y-1 overflow-hidden transition-all duration-300 {{ $serviceActive ? 'max-h-40 opacity-100' : 'max-h-0 opacity-0 hidden' }}">
                        <a href="{{ route('admin.layanan.filedownload') }}"
                            class="flex items-center gap-2 px-5 py-2 text-[11px] font-semibold rounded-xl transition {{ request()->routeIs('admin.layanan.filedownload') ? 'text-[#0F2B5E] bg-blue-100/50' : 'text-gray-400 hover:text-[#0F2B5E] hover:translate-x-1' }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.layanan.filedownload') ? 'bg-blue-600' : 'bg-gray-300' }}"></span>
                            File Download
                        </a>
                        <a href="{{ route('admin.layanan.informasipublik') }}"
                            class="flex items-center gap-2 px-5 py-2 text-[11px] font-semibold rounded-xl transition {{ request()->routeIs('admin.layanan.informasipublik') ? 'text-[#0F2B5E] bg-blue-100/50' : 'text-gray-400 hover:text-[#0F2B5E] hover:translate-x-1' }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.layanan.informasipublik') ? 'bg-blue-600' : 'bg-gray-300' }}"></span>
                            Informasi Publik
                        </a>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <h4 class="px-5 text-[10px] font-black text-gray-300 uppercase tracking-[0.3em]">Management</h4>
                <div class="space-y-1.5">

                    @if (auth()->user()->role == 2)
                        <a href="{{ route('admin.management.user') }}"
                            class="group flex items-center gap-3.5 px-5 py-3 text-sm rounded-2xl transition-all duration-300
                {{ request()->routeIs('admin.management.user') ? 'bg-[#0F2B5E] text-white shadow-lg shadow-blue-900/20 translate-x-1' : 'text-gray-500 hover:text-[#0F2B5E] hover:bg-gray-50' }}">
                            <i data-lucide="users" class="w-5 h-5 opacity-70"></i>
                            <span class="font-bold">User</span>
                        </a>
                    @endif


                    <a href="{{ route('admin.management') }}"
                        class="group flex items-center gap-3.5 px-5 py-3 text-sm rounded-2xl transition-all duration-300
            {{ request()->routeIs('admin.management') ? 'bg-[#0F2B5E] text-white shadow-lg shadow-blue-900/20 translate-x-1' : 'text-gray-500 hover:text-[#0F2B5E] hover:bg-gray-50' }}">
                        <i data-lucide="file-text" class="w-5 h-5 opacity-70"></i>
                        <span class="font-bold">Konten</span>
                    </a>

                </div>
            </div>
        </div>
    </nav>

    {{-- User Profile & Logout Section --}}
    <div class="mt-auto px-4 py-6 border-t border-gray-50 bg-gray-50/30">
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="group flex items-center gap-3.5 px-5 py-3 text-sm font-bold text-red-500 rounded-2xl transition-all duration-300 hover:bg-red-50">
            <i data-lucide="log-out" class="w-5 h-5 transition-transform group-hover:scale-110"></i>
            <span>Keluar Sistem</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
    </div>
</aside>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    // 1. Inisialisasi ikon Lucide saat DOM dimuat
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });

    /**
     * Fungsi Toggle Dropdown yang Dipercantik
     * @param {string} menuId - ID elemen menu (div)
     * @param {string} arrowId - ID elemen ikon panah
     */
    function toggleDropdown(menuId, arrowId) {
        const menu = document.getElementById(menuId);
        const arrow = document.getElementById(arrowId);

        if (!menu || !arrow) return;

        // Cek apakah menu sedang tersembunyi
        const isCollapsed = menu.classList.contains('hidden') || menu.style.maxHeight === '0px';

        if (isCollapsed) {
            // --- PROSES MEMBUKA ---
            menu.classList.remove('hidden');

            // Memberikan sedikit jeda agar transisi CSS terbaca oleh browser
            requestAnimationFrame(() => {
                menu.style.maxHeight = menu.scrollHeight + "px";
                menu.style.opacity = "1";
                arrow.classList.add('rotate-90'); // Putar panah ke bawah
            });
        } else {
            // --- PROSES MENUTUP ---
            menu.style.maxHeight = "0px";
            menu.style.opacity = "0";
            arrow.classList.remove('rotate-90');

            // Sembunyikan elemen setelah transisi selesai (300ms sesuai durasi CSS)
            setTimeout(() => {
                if (menu.style.maxHeight === "0px") {
                    menu.classList.add('hidden');
                }
            }, 300);
        }
    }

    // 2. Logika untuk Mobile Sidebar (Optional jika Anda punya tombol menu)
    function toggleSidebar() {
        const sidebar = document.querySelector('aside');
        sidebar.classList.toggle('-translate-x-full');
    }
</script>
