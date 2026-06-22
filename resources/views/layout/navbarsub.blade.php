@php
    $isHome = request()->routeIs('home');
@endphp

@if ($isHome)
    <nav id="main-nav"
        class="fixed top-10 left-0 right-0 z-[1000] transition-all duration-500 navbar-transparent navbar-text-white">
        <div class="max-w-[88rem] mx-auto px-4 mt-5 sm:px-6 lg:px-8">
            <div id="nav-container"
                class="flex justify-between items-center h-20 px-6 nav-container-transparent rounded-[3rem] transition-all duration-500">

                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-pupr.png') }}" alt="Logo PU" class="h-10">
                    <div class="nav-logo-text">
                        <h1 class="text-xs md:text-sm font-bold leading-tight uppercase">BBWS Cimanuk Cisanggarung</h1>
                        <p class="text-[9px] opacity-80 uppercase tracking-tighter">Direktorat Jenderal Sumber Daya Air
                        </p>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-6 font-medium text-sm">
                    <a href="{{ route('home') }}" class="nav-link hover:text-yellow-400 transition-colors">Beranda</a>

                    <div class="group relative py-4">
                        <span
                            class="flex items-center gap-1 cursor-pointer nav-link hover:text-yellow-400 transition-colors">
                            Profil <i data-lucide="chevron-down" class="w-3 h-3"></i>
                        </span>
                        <div
                            class="absolute top-full left-0 w-48 bg-white text-slate-800 shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 overflow-hidden">
                            <a href="{{ route('guest.strukturorganisasi') }}"
                                class="block px-4 py-3 hover:bg-slate-200">Struktur Organisasi</a>
                            <a href="{{ route('guest.visimisi') }}" class="block px-4 py-3 hover:bg-slate-200">Visi,
                                Misi Dan Fungsi</a>
                            <a href="{{ route('guest.petawilayahkerja') }}"
                                class="block px-4 py-3 hover:bg-slate-200">Peta Wilayah Kerja</a>
                        </div>
                    </div>

                    <div class="group relative py-4">
                        <span
                            class="flex items-center gap-1 cursor-pointer nav-link hover:text-yellow-400 transition-colors">
                            Publikasi <i data-lucide="chevron-down" class="w-3 h-3"></i>
                        </span>
                        <div
                            class="absolute top-full left-0 w-48 bg-white text-slate-800 shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 overflow-hidden">
                            <a href="{{ route('guest.beritabalai') }}" class="block px-4 py-3 hover:bg-slate-200">Berita
                                Balai</a>
                            <a href="{{ route('guest.arboretum') }}"
                                class="block px-4 py-3 hover:bg-slate-200">Arboretum</a>
                            <a href="{{ route('guest.galerifoto') }}" class="block px-4 py-3 hover:bg-slate-200">Galeri
                                Foto</a>
                            <a href="{{ route('guest.galerivideo') }}" class="block px-4 py-3 hover:bg-slate-200">Galeri
                                Video</a>
                        </div>
                    </div>

                    <div class="group relative py-4">
                        <span
                            class="flex items-center gap-1 cursor-pointer nav-link hover:text-yellow-400 transition-colors">
                            Layanan <i data-lucide="chevron-down" class="w-3 h-3"></i>
                        </span>
                        <div
                            class="absolute top-full left-0 w-48 bg-white text-slate-800 shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 overflow-hidden">
                            <a href="{{ route('user.layanan.prosedurpelayanan') }}"
                                class="block px-4 py-3 hover:bg-slate-200">Prosedur Pelayanan</a>
                            <a href="{{ route('user.layanan.daftarinformasi') }}"
                                class="block px-4 py-3 hover:bg-slate-200">Daftar Informasi Publik</a>
                            <a href="{{ route('user.layanan.permohonaninformasi') }}"
                                class="block px-4 py-3 hover:bg-slate-200">Permohonan Informasi</a>
                            <a href="https://perizinansda.pu.go.id/"
                                class="block px-4 py-3 hover:bg-slate-200">Pengajuan Rekomtek</a>
                            <a href="{{ route('user.layanan.survey') }}"
                                class="block px-4 py-3 hover:bg-slate-200">Survey Dan Saran</a>
                        </div>
                    </div>

                    <div class="group relative py-4">
                        <span
                            class="flex items-center gap-1 cursor-pointer nav-link hover:text-yellow-400 transition-colors">
                            Pengaduan <i data-lucide="chevron-down" class="w-3 h-3"></i>
                        </span>
                        <div
                            class="absolute top-full left-0 w-48 bg-white text-slate-800 shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 overflow-hidden">
                            <a href="https://lapor.go.id/" class="block px-4 py-3 hover:bg-slate-200">SPAN-LAPOR</a>
                            <a href="https://wispu.pu.go.id/" class="block px-4 py-3 hover:bg-slate-200">WIS-PU</a>
                            <a href="https://eppid.pu.go.id/" class="block px-4 py-3 hover:bg-slate-200">E-PPID</a>
                        </div>
                    </div>

                    <button class="p-2 hover:bg-white/20 rounded-full transition-colors nav-link">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                </div>

                <button id="hamburger-btn" onclick="toggleMobileMenu()"
                    class="md:hidden p-2 text-white transition-colors duration-500">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </nav>
@else
    <nav class="fixed top-0 left-0 right-0 z-[1000] bg-white shadow-md border-b border-slate-100">
        <div class="max-w-[88rem] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-pupr.png') }}" alt="Logo PU" class="h-10">
                    <div class="text-[#001b6e]">
                        <h1 class="text-xs md:text-sm font-bold leading-tight uppercase">BBWS Cimanuk Cisanggarung</h1>
                        <p class="text-[9px] opacity-80 uppercase tracking-tighter">Direktorat Jenderal Sumber Daya Air
                        </p>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-6 font-medium text-sm text-slate-700">
                    <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>

                    <div class="group relative py-7">
                        <span class="flex items-center gap-1 cursor-pointer hover:text-blue-600 transition-colors">
                            Profil <i data-lucide="chevron-down" class="w-3 h-3"></i>
                        </span>
                        <div
                            class="absolute top-full left-0 w-48 bg-white text-slate-800 shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 overflow-hidden border border-slate-100">
                            <a href="{{ route('guest.strukturorganisasi') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Struktur Organisasi</a>
                            <a href="{{ route('guest.visimisi') }}" class="block px-4 py-3 hover:bg-slate-50">Visi,
                                Misi Dan Fungsi</a>
                            <a href="{{ route('guest.petawilayahkerja') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Peta Wilayah Kerja</a>
                        </div>
                    </div>

                    <div class="group relative py-7">
                        <span class="flex items-center gap-1 cursor-pointer hover:text-blue-600 transition-colors">
                            Publikasi <i data-lucide="chevron-down" class="w-3 h-3"></i>
                        </span>
                        <div
                            class="absolute top-full left-0 w-48 bg-white text-slate-800 shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 overflow-hidden border border-slate-100">
                            <a href="{{ route('guest.beritabalai') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Berita Balai</a>
                            <a href="{{ route('guest.arboretum') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Arboretum</a>
                            <a href="{{ route('guest.galerifoto') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Galeri Foto</a>
                            <a href="{{ route('guest.galerivideo') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Galeri Video</a>
                        </div>
                    </div>

                    <div class="group relative py-7">
                        <span class="flex items-center gap-1 cursor-pointer hover:text-blue-600 transition-colors">
                            Layanan <i data-lucide="chevron-down" class="w-3 h-3"></i>
                        </span>
                        <div
                            class="absolute top-full left-0 w-48 bg-white text-slate-800 shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 overflow-hidden border border-slate-100">
                            <a href="{{ route('user.layanan.prosedurpelayanan') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Prosedur Pelayanan</a>
                            <a href="{{ route('user.layanan.daftarinformasi') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Daftar Informasi Publik</a>
                            <a href="{{ route('user.layanan.permohonaninformasi') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Permohonan Informasi</a>
                            <a href="https://perizinansda.pu.go.id/"
                                class="block px-4 py-3 hover:bg-slate-50">Pengajuan Rekomtek</a>
                            <a href="{{ route('user.layanan.survey') }}"
                                class="block px-4 py-3 hover:bg-slate-50">Survey Dan Saran</a>
                        </div>
                    </div>

                    <div class="group relative py-7">
                        <span class="flex items-center gap-1 cursor-pointer hover:text-blue-600 transition-colors">
                            Pengaduan <i data-lucide="chevron-down" class="w-3 h-3"></i>
                        </span>
                        <div
                            class="absolute top-full left-0 w-48 bg-white text-slate-800 shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 overflow-hidden border border-slate-100">
                            <a href="https://lapor.go.id/" class="block px-4 py-3 hover:bg-slate-50">SPAN-LAPOR</a>
                            <a href="https://wispu.pu.go.id/" class="block px-4 py-3 hover:bg-slate-50">WIS-PU</a>
                            <a href="https://eppid.pu.go.id/" class="block px-4 py-3 hover:bg-slate-50">E-PPID</a>
                        </div>
                    </div>

                    <button class="p-2 hover:bg-slate-100 rounded-full transition-colors">
                        <i data-lucide="search" class="w-4 h-4 text-slate-600"></i>
                    </button>
                </div>

                <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-[#001b6e]">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </nav>
@endif

<div id="mobile-panel" class="fixed inset-0 z-[2000] hidden">
    <div class="absolute inset-0 bg-black/50" onclick="toggleMobileMenu()"></div>

    <div
        class="absolute right-0 top-0 h-full w-72 bg-white shadow-xl flex flex-col p-5 overflow-y-auto transition-transform duration-300">
        <div class="flex justify-between items-center mb-6 pb-4 border-b">
            <span class="font-bold text-[#001b6e] text-lg">Menu Utama</span>
            <button onclick="toggleMobileMenu()">
                <i data-lucide="x" class="w-6 h-6 text-slate-800"></i>
            </button>
        </div>

        <div class="flex flex-col gap-2 font-medium text-slate-700">
            <a href="{{ route('home') }}"
                class="py-3 px-2 border-b border-slate-50 hover:bg-slate-50 rounded-lg transition-colors">
                Beranda
            </a>

            <div class="border-b border-slate-50">
                <button onclick="toggleAccordion('mobile-profil')"
                    class="w-full flex justify-between items-center py-3 px-2 hover:bg-slate-50 rounded-lg">
                    <span>Profil</span>
                    <i data-lucide="chevron-down" id="icon-mobile-profil"
                        class="w-4 h-4 transition-transform duration-300"></i>
                </button>
                <div id="mobile-profil" class="hidden flex-col bg-slate-50/50 rounded-lg mb-2">
                    <a href="{{ route('guest.strukturorganisasi') }}"
                        class="pl-6 py-2.5 text-sm hover:text-blue-600">Struktur Organisasi</a>
                    <a href="{{ route('guest.visimisi') }}" class="pl-6 py-2.5 text-sm hover:text-blue-600">Visi,
                        Misi Dan Fungsi</a>
                    <a href="{{ route('guest.petawilayahkerja') }}"
                        class="pl-6 py-2.5 text-sm hover:text-blue-600">Peta Wilayah Kerja</a>
                </div>
            </div>

            <div class="border-b border-slate-50">
                <button onclick="toggleAccordion('mobile-publikasi')"
                    class="w-full flex justify-between items-center py-3 px-2 hover:bg-slate-50 rounded-lg">
                    <span>Publikasi</span>
                    <i data-lucide="chevron-down" id="icon-mobile-publikasi"
                        class="w-4 h-4 transition-transform duration-300"></i>
                </button>
                <div id="mobile-publikasi" class="hidden flex-col bg-slate-50/50 rounded-lg mb-2">
                    <a href="{{ route('guest.beritabalai') }}" class="pl-6 py-2.5 text-sm hover:text-blue-600">Berita
                        Balai</a>
                    <a href="{{ route('guest.arboretum') }}"
                        class="pl-6 py-2.5 text-sm hover:text-blue-600">Arboretum</a>
                    <a href="{{ route('guest.galerifoto') }}" class="pl-6 py-2.5 text-sm hover:text-blue-600">Galeri
                        Foto</a>
                    <a href="{{ route('guest.galerivideo') }}" class="pl-6 py-2.5 text-sm hover:text-blue-600">Galeri
                        Video</a>
                </div>
            </div>

            <div class="border-b border-slate-50">
                <button onclick="toggleAccordion('mobile-layanan')"
                    class="w-full flex justify-between items-center py-3 px-2 hover:bg-slate-50 rounded-lg">
                    <span>Layanan</span>
                    <i data-lucide="chevron-down" id="icon-mobile-layanan"
                        class="w-4 h-4 transition-transform duration-300"></i>
                </button>
                <div id="mobile-layanan" class="hidden flex-col bg-slate-50/50 rounded-lg mb-2">
                    <a href="{{ route('user.layanan.prosedurpelayanan') }}"
                        class="pl-6 py-2.5 text-sm hover:text-blue-600">Prosedur Pelayanan</a>
                    <a href="#" class="pl-6 py-2.5 text-sm hover:text-blue-600">Daftar Informasi Publik</a>
                    <a href="{{ route('user.layanan.permohonaninformasi') }}"
                        class="pl-6 py-2.5 text-sm hover:text-blue-600">Permohonan Informasi</a>
                    <a href="https://perizinansda.pu.go.id/" class="pl-6 py-2.5 text-sm hover:text-blue-600">Pengajuan
                        Rekomtek</a>
                    <a href="{{ route('user.layanan.survey') }}"
                        class="pl-6 py-2.5 text-sm hover:text-blue-600">Survey Dan Saran</a>
                </div>
            </div>

            <div class="border-b border-slate-50">
                <button onclick="toggleAccordion('mobile-pengaduan')"
                    class="w-full flex justify-between items-center py-3 px-2 hover:bg-slate-50 rounded-lg">
                    <span>Pengaduan</span>
                    <i data-lucide="chevron-down" id="icon-mobile-pengaduan"
                        class="w-4 h-4 transition-transform duration-300"></i>
                </button>
                <div id="mobile-pengaduan" class="hidden flex-col bg-slate-50/50 rounded-lg mb-2">
                    <a href="https://lapor.go.id/" class="pl-6 py-2.5 text-sm hover:text-blue-600">SPAN-LAPOR</a>
                    <a href="https://wispu.pu.go.id/" class="pl-6 py-2.5 text-sm hover:text-blue-600">WIS-PU</a>
                    <a href="https://eppid.pu.go.id/" class="pl-6 py-2.5 text-sm hover:text-blue-600">E-PPID</a>
                </div>
            </div>
        </div>
    </div>
</div>


<main class="{{ $isHome ? '' : 'pt-24' }}">
    @yield('content')
</main>

<script>
    function toggleMobileMenu() {
        const panel = document.getElementById('mobile-panel');
        panel.classList.toggle('hidden');
    }

    @if ($isHome)
        window.addEventListener('scroll', function() {
            const hamburger = document.getElementById('hamburger-btn');
            if (window.scrollY > 50) {
                hamburger.classList.remove('text-white');
                hamburger.classList.add('text-[#001b6e]');
            } else {
                hamburger.classList.remove('text-[#001b6e]');
                hamburger.classList.add('text-white');
            }
        });
    @endif


    // Fungsi buka/tutup panel utama
    function toggleMobileMenu() {
        const panel = document.getElementById('mobile-panel');
        panel.classList.toggle('hidden');
    }

    // Fungsi Dropdown (Accordion) di Mobile
    function toggleAccordion(id) {
        const content = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);

        // Toggle visibility
        content.classList.toggle('hidden');
        content.classList.toggle('flex');

        // Putar icon chevron
        icon.classList.toggle('rotate-180');
    }
</script>
