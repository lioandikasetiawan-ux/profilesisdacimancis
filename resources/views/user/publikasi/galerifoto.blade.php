@extends('layout.style')

@section('content')
    <section class="py-8 md:py-20 min-h-fit overflow-hidden">
        {{-- Decorative Background Elements --}}
        <div class="absolute inset-0 overflow-hidden">
            <div
                class="absolute -top-40 -right-40 w-80 h-80 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
            </div>
            <div
                class="absolute -bottom-40 -left-40 w-80 h-80 bg-yellow-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000">
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
            {{-- Header Galeri dengan Desain Lebih Menarik --}}
            <div class="text-center mb-16 relative">
                {{-- Decorative Icon --}}
                <div class="absolute inset-0 flex items-center justify-center -top-10 opacity-5">
                    <i class="fas fa-images text-9xl text-slate-900"></i>
                </div>

                {{-- Badge --}}
                <div
                    class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm px-5 py-1.5 rounded-full shadow-lg border border-white/50 mb-5 hover:shadow-xl transition-shadow">
                    <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full animate-pulse"></span>
                    <span class="text-blue-600 font-bold tracking-[0.2em] uppercase text-[10px]">Dokumentasi</span>
                    <span class="w-1.5 h-1.5 bg-blue-400 rounded-full animate-pulse animation-delay-1000"></span>
                </div>

                {{-- Main Title --}}
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-4 relative">
                    <span class="bg-clip-text  text-[#001b6e]">
                        Galeri Foto
                    </span>
                </h1>

                <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>

                {{-- Description --}}
                <p class="text-slate-500 text-base max-w-3xl mx-auto leading-relaxed">
                    <i class="fas fa-quote-left text-yellow-400 opacity-50 mr-1 text-xs"></i>
                    Kumpulan dokumentasi kegiatan, infrastruktur, dan infografis BBWS Cimanuk Cisanggarung
                    <i class="fas fa-quote-right text-yellow-400 opacity-50 ml-1 text-xs"></i>
                </p>
            </div>

            {{-- Container Filter --}}
            <div class="max-w-7xl mx-auto px-4 mb-12">
                <div class="flex flex-wrap items-center justify-center gap-3 md:gap-4">

                    {{-- Tombol "Semua" --}}
                    <a href="{{ route('guest.galerifoto') }}"
                        class="px-7 py-3 rounded-full font-bold text-sm md:text-base transition-all duration-300
            {{ !request('category')
                ? 'bg-blue-600 text-white shadow-[0_10px_25px_rgba(37,99,235,0.4)] scale-105 border border-blue-500/20'
                : 'bg-gray-100 text-slate-600 hover:bg-gray-200 hover:text-blue-700 border border-transparent' }}">
                        Semua
                    </a>

                    {{-- Loop Kategori dari Database --}}
                    @foreach ($categories as $cat)
                        <a href="{{ route('guest.galerifoto', ['category' => $cat->category]) }}"
                            class="px-7 py-3 rounded-full font-bold text-sm md:text-base transition-all duration-300
                {{ request('category') == $cat->category
                    ? 'bg-blue-600 text-white shadow-[0_10px_25px_rgba(37,99,235,0.4)] scale-105 border border-blue-500/20'
                    : 'bg-gray-100 text-slate-600 hover:bg-gray-200 hover:text-blue-700 border border-transparent' }}">
                            {{ $cat->category }}
                        </a>
                    @endforeach

                </div>
            </div>


            {{-- Grid Galeri dengan Ukuran Card Lebih Kecil --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 auto-rows-fr">
                @forelse($galleries as $index => $gallery)
                    <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-500 border border-slate-100 flex flex-col transform hover:-translate-y-1 cursor-pointer"
                        onclick="openLightbox({{ $index }})" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">

                        {{-- Area Foto dengan Ukuran Lebih Proporsional --}}
                        <div class="relative h-48 overflow-hidden">
                            {{-- Gambar Utama --}}
                            <img src="{{ asset('storage/' . $gallery->image) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="{{ $gallery->title }}" loading="lazy">

                            {{-- Overlay Gradient --}}
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>

                            {{-- Badge Kategori --}}
                            <div
                                class="absolute top-3 left-3 transform -translate-y-1 group-hover:translate-y-0 transition-transform duration-300">
                                <span
                                    class="bg-white/95 backdrop-blur-md text-blue-600 text-[8px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider shadow-md border border-white/50 flex items-center gap-1">
                                    <i class="fas fa-tag text-yellow-500 text-[8px]"></i>
                                    {{ $gallery->category }}
                                </span>
                            </div>

                            {{-- Zoom Icon --}}
                            <div
                                class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 transform scale-75 group-hover:scale-100">
                                <div
                                    class="bg-white/95 w-10 h-10 rounded-xl flex items-center justify-center shadow-xl text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-300 cursor-pointer">
                                    <i class="fas fa-search-plus text-sm"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Konten Deskripsi dengan Padding Lebih Kecil --}}
                        <div class="p-4 flex flex-col flex-grow">
                            {{-- Date --}}
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-1.5 text-slate-400">
                                    <i class="fas fa-calendar-alt text-[10px]"></i>
                                    <span class="text-[9px] font-medium uppercase tracking-wide">
                                        {{ \Carbon\Carbon::parse($gallery->published_at)->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Title --}}
                            <h3
                                class="text-base font-bold text-slate-900 mb-2 leading-snug group-hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                                {{ $gallery->title }}
                            </h3>

                            {{-- Author Info --}}
                            <div class="flex items-center justify-between mt-auto pt-3 border-t border-slate-100">
                                <div class="flex items-center gap-1.5">
                                    <div
                                        class="w-6 h-6 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center text-white text-[9px] font-bold shadow-md">
                                        {{ substr($gallery->author, 0, 2) }}
                                    </div>
                                    <span class="text-slate-500 text-[9px] font-medium">
                                        {{ $gallery->author }}
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>
                @empty
                    {{-- Empty State dengan Desain Lebih Kecil --}}
                    <div
                        class="col-span-full py-20 text-center bg-gradient-to-br from-slate-50 to-white rounded-[3rem] border-2 border-dashed border-slate-200 shadow-inner">
                        <div class="relative inline-block">
                            {{-- Icon Container --}}
                            <div
                                class="relative w-24 h-24 bg-gradient-to-br from-slate-100 to-slate-200 rounded-[2rem] flex items-center justify-center mx-auto mb-6 shadow-lg">
                                <i class="fas fa-images text-4xl text-slate-400"></i>
                                <div
                                    class="absolute -top-2 -right-2 w-6 h-6 bg-yellow-400 rounded-full flex items-center justify-center text-white text-[9px] font-bold animate-bounce">
                                    <i class="fas fa-camera text-[8px]"></i>
                                </div>
                            </div>
                        </div>

                        <h3 class="text-xl font-bold text-slate-700 mb-2">Belum Ada Foto</h3>
                        <p class="text-slate-400 text-sm max-w-md mx-auto mb-6">
                            Maaf, koleksi galeri kami sedang diperbarui.
                        </p>

                        {{-- Action Buttons --}}
                        <div class="flex items-center justify-center gap-3">
                            <button onclick="window.location.reload()"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-semibold shadow-md hover:shadow-lg transition-all inline-flex items-center gap-1.5 text-xs group">
                                <i
                                    class="fas fa-sync-alt group-hover:rotate-180 transition-transform duration-500 text-xs"></i>
                                Refresh
                            </button>
                            <a href="/"
                                class="bg-white hover:bg-slate-50 text-slate-600 px-5 py-2.5 rounded-xl font-semibold shadow-md hover:shadow-lg transition-all inline-flex items-center gap-1.5 border border-slate-200 text-xs">
                                <i class="fas fa-home text-xs"></i>
                                Beranda
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Paginasi dengan Desain Lebih Modern --}}
            @if ($galleries->hasPages())
                <div class="mt-12 flex justify-center">
                    <div class="bg-white/80 backdrop-blur-xl px-5 py-3 rounded-xl shadow-xl border border-white/50">
                        {{ $galleries->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Lightbox Modal --}}
    <div id="lightbox"
        class="fixed inset-0 bg-black z-[9999] hidden flex-col items-center justify-between py-6 px-4 md:px-10"
        onclick="closeLightbox()">

        {{-- Header --}}
        <div class="w-full max-w-6xl flex items-center justify-between z-[10000] mb-2" onclick="event.stopPropagation()">
            <div class="flex items-center gap-4">
                <div class="bg-blue-600 text-white text-[10px] font-black px-3 py-1 rounded-lg shadow-lg">
                    <span id="lightbox-counter">1/1</span>
                </div>
                <h3 id="lightbox-title"
                    class="text-white font-bold text-sm md:text-base tracking-wide truncate max-w-[250px]"></h3>
            </div>

            <button onclick="closeLightbox()"
                class="text-white/40 hover:text-white transition-all p-2 bg-white/5 rounded-full hover:bg-white/20">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        {{-- Area Utama Gambar (Dibatasi ukurannya) --}}
        <div class="relative w-full flex-1 flex items-center justify-center overflow-hidden"
            onclick="event.stopPropagation()">

            {{-- Navigasi L --}}
            <button onclick="prevImage()"
                class="absolute left-0 md:left-2 text-white/20 hover:text-white p-4 transition-all z-[10000] hidden md:block">
                <i class="fas fa-chevron-left text-4xl"></i>
            </button>

            {{-- Frame Gambar --}}
            <div class="w-full h-full flex items-center justify-center p-2 md:p-6">
                <img id="lightbox-image" src="" alt=""
                    class="max-w-full max-h-[75vh] w-auto h-auto object-contain rounded-lg shadow-[0_0_40px_rgba(0,0,0,0.7)] border border-white/10 transition-all duration-300">
            </div>

            {{-- Navigasi R --}}
            <button onclick="nextImage()"
                class="absolute right-0 md:right-2 text-white/20 hover:text-white p-4 transition-all z-[10000] hidden md:block">
                <i class="fas fa-chevron-right text-4xl"></i>
            </button>
        </div>

        {{-- Footer: Deskripsi & Thumbnail --}}
        <div class="w-full max-w-4xl flex flex-col items-center gap-4 mt-2" onclick="event.stopPropagation()">
            <div class="bg-white/5 backdrop-blur-md px-6 py-3 rounded-2xl border border-white/10 w-full md:w-auto">
                <p id="lightbox-desc" class="text-white/70 text-center text-xs md:text-sm font-medium italic line-clamp-2">
                </p>
            </div>

            <div class="flex gap-2 overflow-x-auto max-w-full px-4 py-2 no-scrollbar scroll-smooth">
                @foreach ($galleries as $index => $thumb)
                    <div onclick="openLightbox({{ $index }})"
                        class="thumb-item flex-shrink-0 w-14 h-10 md:w-20 md:h-14 rounded-lg border-2 border-transparent cursor-pointer overflow-hidden opacity-30 hover:opacity-100 transition-all"
                        data-index="{{ $index }}">
                        <img src="{{ asset('storage/' . $thumb->image) }}" class="w-full h-full object-cover">
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        #lightbox-image {
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.5));
        }

        .img-fade-in {
            animation: imgFade 0.4s ease-out;
        }

        @keyframes imgFade {
            from {
                opacity: 0;
                transform: scale(0.98);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>

    <script>
        let currentIndex = 0;
        // Mengambil data item galeri dari Laravel paginator
        const galleries = @json($galleries->items());
        // URL Base Storage yang dinamis (mengikuti domain server)
        const storageBaseUrl = "{{ asset('storage') }}/";

        function openLightbox(index) {
            currentIndex = index;
            updateLightbox();
            document.getElementById('lightbox').classList.replace('hidden', 'flex');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.replace('flex', 'hidden');
            document.body.style.overflow = 'auto';
        }

        function updateLightbox() {
            const gallery = galleries[currentIndex];
            const img = document.getElementById('lightbox-image');
            const title = document.getElementById('lightbox-title');
            const desc = document.getElementById('lightbox-desc');
            const counter = document.getElementById('lightbox-counter');

            // Fade out effect
            img.style.opacity = '0';

            setTimeout(() => {
                // Gabungkan Base URL dengan path dari database
                img.src = storageBaseUrl + gallery.image;
                title.innerText = gallery.title;
                desc.innerText = gallery.description || 'Kategori: ' + gallery.category;
                counter.innerText = (currentIndex + 1) + ' / ' + galleries.length;

                // Fade in effect
                img.onload = () => {
                    img.style.opacity = '1';
                };
            }, 150);
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + galleries.length) % galleries.length;
            updateLightbox();
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % galleries.length;
            updateLightbox();
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (!document.getElementById('lightbox').classList.contains('hidden')) {
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowLeft') prevImage();
                if (e.key === 'ArrowRight') nextImage();
            }
        });
    </script>

    <style>
        #lightbox-image {
            transition: opacity 0.3s ease-in-out;
        }
    </style>
@endsection
