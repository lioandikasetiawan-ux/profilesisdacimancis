@extends('layout.style')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-4 relative">
                <span class="bg-clip-text text-[#001b6e]">
                    Prosedure Pelayanan
                </span>
            </h1>
            <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>
            <p class="text-gray-600 pt-5">BBWS Cimanuk Cisanggarung memberikan layanan publik yang transparan dan mudah
                diakses.
            </p>
        </div>

        <div class="flex overflow-x-auto no-scrollbar pb-2 mb-8 gap-2 snap-x touch-pan-x" id="tab-buttons">
            <button onclick="switchTab('permohonan')"
                class="tab-btn active-tab px-6 py-2 rounded-full font-medium transition-all whitespace-nowrap snap-start shrink-0">
                Permohonan Data & Informasi
            </button>
            <button onclick="switchTab('pengaduan')"
                class="tab-btn inactive-tab px-6 py-2 rounded-full font-medium transition-all whitespace-nowrap snap-start shrink-0">
                Layanan Pengaduan
            </button>
            <button onclick="switchTab('aset')"
                class="tab-btn inactive-tab px-6 py-2 rounded-full font-medium transition-all whitespace-nowrap snap-start shrink-0">
                Penegasan Aset BMN
            </button>
            <button onclick="switchTab('alat-berat')"
                class="tab-btn inactive-tab px-6 py-2 rounded-full font-medium transition-all whitespace-nowrap snap-start shrink-0">
                Bantuan Alat Berat
            </button>
            <button onclick="switchTab('umum')"
                class="tab-btn inactive-tab px-6 py-2 rounded-full font-medium transition-all whitespace-nowrap snap-start shrink-0">
                Pelayanan Umum
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">

            <div id="permohonan" class="tab-content block p-6 md:p-10">
                <div class="grid md:grid-cols-3 gap-10 items-start">
                    <div class="md:col-span-1">
                        <span class="bg-blue-100 text-blue-600 text-xs font-bold px-3 py-1 rounded-full uppercase">Layanan
                            Informasi</span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-4 mb-4">Prosedur Permohonan Data & Informasi</h3>
                        <p class="text-gray-600 mb-6 text-justify">Prosedur bagi masyarakat atau instansi yang membutuhkan
                            data teknis
                            terkait wilayah sungai.</p>

                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center gap-3 text-gray-600">
                                <span
                                    class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">1</span>
                                <span>Pengajuan via Petugas/Website</span>
                            </li>
                            <li class="flex items-center gap-3 text-gray-600">
                                <span
                                    class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">2</span>
                                <span>Verifikasi Berkas</span>
                            </li>
                            <li class="flex items-center gap-3 text-gray-600">
                                <span
                                    class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">3</span>
                                <span>Pengolahan Data</span>
                            </li>
                        </ul>

                        <a href="{{ route('user.layanan.permohonaninformasi') }}"
                            class="inline-flex items-center justify-center w-full px-6 py-3 mb-6 font-bold text-white transition-all bg-blue-600 rounded-full hover:bg-blue-700 shadow-lg shadow-blue-200 group">
                            Ajukan Permohonan Data

                        </a>
                    </div>

                    <div class="md:col-span-2">
                        <div class="relative group cursor-zoom-in rounded-xl overflow-hidden shadow-md border border-gray-200"
                            onclick="openModal('{{ asset('images/sop3.jpg') }}')">
                            <img src="{{ asset('images/sop3.jpg') }}" alt="Prosedur Permohonan"
                                class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <div
                                    class="bg-white/90 text-gray-800 px-4 py-2 rounded-full font-medium flex items-center gap-2 shadow-lg text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Perbesar Gambar
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="pengaduan" class="tab-content hidden p-6 md:p-10">
                <div class="grid md:grid-cols-3 gap-10 items-start">
                    <div class="md:col-span-1">
                        <span class="bg-red-100 text-red-600 text-xs font-bold px-3 py-1 rounded-full uppercase">Layanan
                            Pengaduan</span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-4 mb-4">Prosedur Pelayanan Pengaduan</h3>
                        <p class="text-gray-600 mb-6 text-justify">Masyarakat dapat melaporkan keluhan atau aspirasi terkait
                            infrastruktur SDA melalui kanal resmi.</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 bg-gray-50 rounded-lg text-center border border-gray-100">
                                <p class="text-sm text-gray-500">Waktu Tunggu</p>
                                <p class="font-bold text-gray-800">Sesuai SOP</p>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-lg text-center border border-gray-100">
                                <p class="text-sm text-gray-500">Biaya</p>
                                <p class="font-bold text-green-600">Gratis</p>
                            </div>
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <div class="relative group cursor-zoom-in rounded-xl overflow-hidden shadow-md border border-gray-200"
                            onclick="openModal('{{ asset('images/sop1.jpg') }}')">
                            <img src="{{ asset('images/sop1.jpg') }}" alt="Prosedur Pengaduan"
                                class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <div
                                    class="bg-white/90 text-gray-800 px-4 py-2 rounded-full font-medium flex items-center gap-2 shadow-lg text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Perbesar Gambar
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- aset BMN --}}
            <div id="aset" class="tab-content hidden p-6 md:p-10">
                <div class="grid md:grid-cols-3 gap-10 items-start">
                    <div class="md:col-span-1">
                        <span class="bg-green-100 text-green-600 text-xs font-bold px-3 py-1 rounded-full uppercase">
                            Layanan Aset
                        </span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-4 mb-4">Prosedur Penegasan Batas Aset</h3>
                        <p class="text-gray-600 mb-6">
                            Layanan bagi masyarakat atau instansi untuk mendapatkan kejelasan batas wilayah sungai dan aset
                            negara yang dikelola BBWS.
                        </p>

                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center gap-3 text-gray-600">
                                <span
                                    class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">1</span>
                                <span>Permohonan Penegasan Batas</span>
                            </li>
                            <li class="flex items-center gap-3 text-gray-600">
                                <span
                                    class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">2</span>
                                <span>Peninjauan & Survei Lapangan</span>
                            </li>
                            <li class="flex items-center gap-3 text-gray-600">
                                <span
                                    class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">3</span>
                                <span>Penerbitan Surat Keterangan</span>
                            </li>
                        </ul>

                    </div>

                    <div class="md:col-span-2">
                        <div class="relative group cursor-zoom-in rounded-xl overflow-hidden shadow-md border border-gray-200"
                            onclick="openModal('{{ asset('images/sop4.jpg') }}')">
                            <img src="{{ asset('images/sop4.jpg') }}" alt="Prosedur Penegasan Aset"
                                class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">

                            <div
                                class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <div
                                    class="bg-white/90 text-gray-800 px-4 py-2 rounded-full font-medium flex items-center gap-2 shadow-lg text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Perbesar Gambar
                                </div>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-3 text-center italic">*Klik gambar untuk melihat detail prosedur
                        </p>
                    </div>
                </div>
            </div>

            {{-- alatberat --}}
            <div id="alat-berat" class="tab-content hidden p-6 md:p-10">
                <div class="grid md:grid-cols-3 gap-10 items-start">
                    {{-- Sisi Kiri: Informasi Layanan --}}
                    <div class="md:col-span-1">
                        <span
                            class="bg-amber-600 text-amber-100 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                            Layanan Teknis
                        </span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-4 mb-4">Permohonan Normalisasi & Bantuan Alat Berat
                        </h3>
                        <p class="text-gray-600 mb-6 leading-relaxed text-justify">
                            Layanan ini disediakan untuk penanganan darurat banjir atau pemeliharaan sungai melalui
                            pengerukan sedimen (normalisasi) guna menjaga kapasitas tampung aliran air.
                        </p>

                        {{-- Fitur Utama Layanan --}}
                        <div class="space-y-4 mb-8">
                            <div class="flex items-center gap-4 p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                                <div
                                    class="w-10 h-10 bg-emerald-500 text-white rounded-lg flex items-center justify-center shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] text-emerald-600 font-bold uppercase tracking-tighter">Estimasi
                                        Waktu</p>
                                    <p class="text-sm font-bold text-gray-800">Maks. 7 Hari Kerja</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 p-4 bg-amber-50 rounded-xl border border-amber-100">
                                <div
                                    class="w-10 h-10 bg-amber-500 text-white rounded-lg flex items-center justify-center shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] text-amber-600 font-bold uppercase tracking-tighter">Biaya
                                        Layanan</p>
                                    <p class="text-sm font-bold text-gray-800">Gratis (Tanpa Pungli)</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sisi Kanan: Visual SOP --}}
                    <div class="md:col-span-2">
                        <div class="relative group cursor-zoom-in rounded-2xl overflow-hidden shadow-2xl border-4 border-white"
                            onclick="openModal('{{ asset('images/sop5.jpg') }}')">
                            <img src="{{ asset('/images/sop5.jpg') }}" alt="SOP Normalisasi dan Alat Berat"
                                class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-110">

                            <div
                                class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <div
                                    class="bg-white/90 text-gray-800 px-4 py-2 rounded-full font-medium flex items-center gap-2 shadow-lg text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Perbesar Gambar
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

            {{-- layanan umum --}}
            <div id="umum" class="tab-content hidden p-6 md:p-10">
                <div class="grid md:grid-cols-3 gap-10 items-start">
                    <div class="md:col-span-1">
                        <span class="bg-amber-100 text-amber-600 text-xs font-bold px-3 py-1 rounded-full uppercase">
                            Layanan Publik
                        </span>
                        <h3 class="text-2xl font-bold text-gray-800 mt-4 mb-4">Pelayanan Umum dan Lainnya</h3>
                        <p class="text-gray-600 mb-6 text-justify">
                            Prosedur layanan bagi masyarakat untuk studi banding, kunjungan kerja, pelayanan informasi
                            kegiatan, serta sosialisasi dan edukasi di lingkungan BBWS Cimanuk Cisanggarung.
                        </p>


                    </div>

                    <div class="md:col-span-2">
                        <div class="relative group cursor-zoom-in rounded-xl overflow-hidden shadow-md border border-gray-200"
                            onclick="openModal('../images/sop2.jpg')">

                            <img src="../images/sop2.jpg" alt="Prosedur Pelayanan Umum"
                                class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">

                            <div
                                class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <div
                                    class="bg-white/90 text-gray-800 px-4 py-2 rounded-full font-medium flex items-center gap-2 shadow-lg text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Perbesar Gambar
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="imageModal"
        class="fixed inset-0 z-[9999] hidden bg-black/85 backdrop-blur-md items-center justify-center p-4 transition-all duration-300"
        onclick="closeModal()">
        <button class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <div class="relative max-w-4xl w-full flex justify-center" onclick="event.stopPropagation()">
            <img id="modalImg" src=""
                class="max-w-full max-h-[90vh] rounded-lg shadow-2xl border border-white/10 transform transition-transform duration-300 scale-95 opacity-0">
        </div>
    </div>

    <button id="backToTop" onclick="scrollToTop()"
        class="fixed bottom-8 right-8 z-50 p-3 bg-white text-blue-600 border border-slate-200 rounded-full shadow-lg opacity-0 translate-y-10 invisible transition-all duration-300 hover:bg-blue-600 hover:text-white group"
        aria-label="Back to Top">
        <svg class="w-5 h-5 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    <script>
        const backToTopButton = document.getElementById("backToTop");

        window.onscroll = function() {
            if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                backToTopButton.classList.remove("opacity-0", "translate-y-10", "invisible");
                backToTopButton.classList.add("opacity-100", "translate-y-0", "visible");
            } else {
                backToTopButton.classList.add("opacity-0", "translate-y-10", "invisible");
                backToTopButton.classList.remove("opacity-100", "translate-y-0", "visible");
            }
        };

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>



    <style>
        .active-tab {
            background-color: #2563eb;
            color: white;
            box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.39);
        }

        .inactive-tab {
            background-color: #f3f4f6;
            color: #4b5563;
        }

        .inactive-tab:hover {
            background-color: #e5e7eb;
        }
    </style>

    <script>
        function switchTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
                content.classList.remove('block');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active-tab');
                btn.classList.add('inactive-tab');
            });
            document.getElementById(tabId).classList.remove('hidden');
            document.getElementById(tabId).classList.add('block');
            event.currentTarget.classList.remove('inactive-tab');
            event.currentTarget.classList.add('active-tab');
        }

        function openModal(imageSrc) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImg');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modalImg.src = imageSrc;
            setTimeout(() => {
                modalImg.classList.remove('scale-95', 'opacity-0');
                modalImg.classList.add('scale-100', 'opacity-100');
            }, 50);
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImg');
            modalImg.classList.remove('scale-100', 'opacity-100');
            modalImg.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = 'auto';
            }, 200);
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === "Escape") closeModal();
        });
    </script>
@endsection
