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
            {{-- Header Section with Decorative Elements --}}
            <div class="text-center mb-16 relative">
                <div class="absolute inset-0 flex items-center justify-center -top-10 opacity-5">
                    <i class="fas fa-film text-9xl text-slate-900"></i>
                </div>
                <span
                    class="inline-block px-4 py-1.5 bg-blue-100 text-blue-600 rounded-full text-xs font-semibold mb-5 shadow-sm">
                    <i class="fas fa-camera-retro mr-1.5"></i>Koleksi Video
                </span>
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-4 relative">
                    <span class="bg-clip-text text-[#001b6e]">
                        Galeri Video
                    </span>
                </h1>
                <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>
                <p class="text-slate-500 text-base max-w-2xl mx-auto">Temukan inspirasi dan informasi melalui video-video
                    pilihan kami</p>
            </div>

            {{-- Cek ketersediaan variabel $videos --}}
            @if (isset($videos) && $videos->count() > 0)
                @php $latest = $videos->first(); @endphp

                {{-- AREA VIDEO UTAMA --}}
                <div class="mb-20 relative">
                    {{-- Background Decoration --}}
                    <div
                        class="absolute -top-10 -right-10 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
                    </div>
                    <div
                        class="absolute -bottom-10 -left-10 w-72 h-72 bg-yellow-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center relative">
                        <div class="lg:col-span-8 group">
                            <div class="relative">
                                {{-- Video Player with Enhanced Design --}}
                                <div
                                    class="aspect-video relative overflow-hidden rounded-[2.5rem] shadow-2xl bg-black ring-4 ring-white ring-opacity-50">
                                    <iframe id="main-video" class="w-full h-full"
                                        src="https://www.youtube.com/embed/{{ $latest->getYoutubeId() }}" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>

                                    {{-- Overlay Gradient --}}
                                    <div
                                        class="absolute inset-0 pointer-events-none bg-gradient-to-t from-slate-900/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                    </div>
                                </div>

                                {{-- Video Badge --}}
                                <div
                                    class="absolute -top-3 -left-3 bg-gradient-to-r from-yellow-400 to-yellow-500 text-slate-900 px-4 py-2 rounded-xl shadow-xl flex items-center gap-1.5 transform hover:scale-105 transition-transform">
                                    <i class="fas fa-star text-xs"></i>
                                    <span class="font-bold text-xs">VIDEO TERBARU</span>
                                    <i class="fas fa-star text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-4">
                            <div
                                class="bg-white/80 backdrop-blur-xl p-6 rounded-[2rem] shadow-2xl border border-white/50 relative group hover:shadow-3xl transition-all duration-500">
                                {{-- Decorative Elements --}}
                                <div
                                    class="absolute -top-3 -right-3 w-16 h-16 bg-yellow-400 rounded-full opacity-20 group-hover:opacity-30 transition-opacity">
                                </div>

                                <div class="relative">
                                    <div class="flex items-center gap-2 mb-4">
                                        <span
                                            class="bg-gradient-to-r from-blue-600 to-blue-400 text-white text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider shadow-lg">
                                            <i class="fas fa-play-circle mr-1"></i>Sedang Diputar
                                        </span>
                                        <span class="text-slate-400 text-xs">
                                            <i class="far fa-clock mr-1"></i>
                                            {{ \Carbon\Carbon::parse($latest->published_at)->diffForHumans() }}
                                        </span>
                                    </div>

                                    <h2 id="main-video-title" class="text-xl font-black text-slate-900 mb-3 leading-tight">
                                        {{ $latest->title }}
                                    </h2>

                                    <p id="main-video-desc"
                                        class="text-slate-500 text-xs leading-relaxed mb-4 line-clamp-2">
                                        {{ $latest->description }}
                                    </p>

                                    <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                                        <div class="flex items-center gap-1.5 text-slate-400">
                                            <i class="fas fa-calendar-alt text-[10px]"></i>
                                            <span class="text-[9px] font-medium">
                                                {{ \Carbon\Carbon::parse($latest->published_at)->translatedFormat('l, d F Y') }}
                                            </span>
                                        </div>
                                        <button
                                            onclick="changeVideo('https://www.youtube.com/embed/{{ $latest->getYoutubeId() }}?autoplay=1', '{{ addslashes($latest->title) }}', '{{ addslashes($latest->description) }}')"
                                            class="bg-slate-100 hover:bg-blue-600 hover:text-white text-slate-600 w-8 h-8 rounded-xl flex items-center justify-center transition-all duration-300 group/btn">
                                            <i
                                                class="fas fa-redo-alt group-hover/btn:rotate-180 transition-transform duration-500 text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Filter Section --}}
                <div class="mb-10 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 text-xs"><i class="fas fa-video mr-1.5"></i>{{ $videos->count() }}
                            Video</span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="text-slate-400 text-xs">Diurutkan dari terbaru</span>
                    </div>
                    <div class="flex gap-1.5">
                        <button
                            class="px-4 py-2 bg-white rounded-xl shadow-sm hover:shadow-md text-slate-600 hover:text-blue-600 transition-all text-xs font-semibold border border-slate-200 hover:border-blue-200">
                            <i class="fas fa-th-large mr-1.5 text-xs"></i>Vidio Keseluruhan
                        </button>
                    </div>
                </div>

                {{-- GRID KOLEKSI VIDEO DENGAN UKURAN LEBIH KECIL --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach ($videos as $index => $video)
                        <div class="group bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-500 border border-slate-100 flex flex-col cursor-pointer transform hover:-translate-y-1"
                            onclick="changeVideo('https://www.youtube.com/embed/{{ $video->getYoutubeId() }}?autoplay=1', '{{ addslashes($video->title) }}', '{{ addslashes($video->description) }}')"
                            data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">

                            <div class="relative aspect-video overflow-hidden">
                                <img src="{{ $video->getThumbnail() }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="{{ $video->title }}">

                                {{-- Overlay Gradient --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                </div>

                                {{-- Play Button Overlay Lebih Kecil --}}
                                <div
                                    class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 transform scale-75 group-hover:scale-100">
                                    <div
                                        class="bg-white/95 w-10 h-10 rounded-xl flex items-center justify-center shadow-xl text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-300">
                                        <i class="fas fa-play text-sm"></i>
                                    </div>
                                </div>

                                {{-- Duration Badge --}}
                                @if (isset($video->duration))
                                    <div
                                        class="absolute bottom-2 right-2 bg-slate-900/90 text-white text-[8px] px-2 py-1 rounded-lg backdrop-blur-sm">
                                        <i class="far fa-clock mr-0.5 text-[8px]"></i>{{ $video->duration }}
                                    </div>
                                @endif
                            </div>

                            <div class="p-3 flex-1">
                                <div class="flex items-start justify-between gap-1.5 mb-1.5">
                                    <h3
                                        class="font-bold text-slate-900 text-sm leading-snug group-hover:text-blue-600 transition-colors line-clamp-2 flex-1">
                                        {{ $video->title }}
                                    </h3>
                                    <span
                                        class="bg-slate-100 text-slate-400 text-[8px] font-bold px-1.5 py-0.5 rounded-md whitespace-nowrap">
                                        #{{ ($videos->currentPage() - 1) * $videos->perPage() + $loop->iteration }}
                                    </span>
                                </div>

                                <p class="text-slate-500 text-[10px] mb-2 line-clamp-2">
                                    {{ Str::limit($video->description, 60) }}
                                </p>

                                <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                                    <div class="flex items-center gap-1.5 text-slate-400">
                                        <i class="fas fa-calendar-alt text-[8px]"></i>
                                        <span class="text-[7px] font-medium uppercase tracking-wider">
                                            {{ \Carbon\Carbon::parse($video->published_at)->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination with Enhanced Design --}}
                <div class="mt-16 flex justify-center">
                    <div class="bg-white/80 backdrop-blur-xl px-5 py-3 rounded-xl shadow-lg border border-white/50">
                        {{ $videos->links() }}
                    </div>
                </div>
            @else
                {{-- Empty State dengan Ukuran Lebih Kecil --}}
                <div
                    class="py-24 text-center bg-gradient-to-br from-slate-50 to-white rounded-[3rem] border-2 border-dashed border-slate-200 shadow-inner">
                    <div class="relative inline-block">
                        <div class="absolute inset-0 bg-yellow-400 rounded-full blur-3xl opacity-20 animate-pulse"></div>
                        <div
                            class="relative w-24 h-24 bg-gradient-to-br from-slate-100 to-slate-200 rounded-[2rem] flex items-center justify-center mx-auto mb-6 shadow-lg">
                            <i class="fas fa-video-slash text-4xl text-slate-400"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-slate-700 mb-2">Belum Ada Video</h3>
                    <p class="text-slate-400 text-sm max-w-md mx-auto mb-6">Video akan segera hadir. Pantau terus halaman
                        ini untuk mendapatkan informasi terbaru dari kami.</p>
                    <button onclick="window.location.reload()"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold shadow-md hover:shadow-lg transition-all inline-flex items-center gap-1.5 text-sm group">
                        <i class="fas fa-sync-alt group-hover:rotate-180 transition-transform duration-500 text-sm"></i>
                        Refresh Halaman
                    </button>
                </div>
            @endif
        </div>
    </section>

    <style>
        @keyframes blob {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-1000 {
            animation-delay: 1s;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        .shadow-3xl {
            box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <script>
        function changeVideo(url, title, desc) {
            // Update video source with autoplay
            document.getElementById('main-video').src = url;

            // Update title and description with animation
            const titleElement = document.getElementById('main-video-title');
            const descElement = document.getElementById('main-video-desc');

            titleElement.style.opacity = '0';
            descElement.style.opacity = '0';

            setTimeout(() => {
                titleElement.innerText = title;
                descElement.innerText = desc;
                titleElement.style.opacity = '1';
                descElement.style.opacity = '1';
            }, 300);

            // Smooth scroll to video
            window.scrollTo({
                top: 120,
                behavior: 'smooth'
            });

            // Add visual feedback
            const mainVideo = document.querySelector('.aspect-video');
            mainVideo.classList.add('ring-2', 'ring-yellow-400', 'ring-opacity-50');
            setTimeout(() => {
                mainVideo.classList.remove('ring-2', 'ring-yellow-400', 'ring-opacity-50');
            }, 800);
        }

        // AOS-like animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('[data-aos]');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });

            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(15px)';
                card.style.transition = 'all 0.5s ease';
                observer.observe(card);
            });
        });
    </script>
@endsection
