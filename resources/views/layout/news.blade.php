<section class="max-w-7xl mx-auto px-6 py-20 bg-gradient-to-br relative overflow-hidden">
    {{-- Decorative Elements --}}
    <div class="absolute inset-0 pointer-events-none">
        <div
            class="absolute top-20 left-10 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
        </div>
        <div
            class="absolute top-40 right-10 w-72 h-72 bg-yellow-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute -bottom-32 left-1/2 w-72 h-72 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000">
        </div>
    </div>

    {{-- Header Section dengan Dekorasi Premium --}}
    <div class="relative text-center mb-20">
        <div
            class="inline-flex items-center gap-2 bg-blue-50/80 backdrop-blur-sm px-5 py-2 rounded-full mb-6 shadow-sm border border-blue-100">
            <i class="fas fa-newspaper text-[#001b6e] text-sm"></i>
            <span class="text-[#001b6e] font-semibold tracking-widest text-xs uppercase">
                Informasi Terkini
            </span>
        </div>

        <h2 class="text-3xl md:text-4xl font-extrabold mb-5 leading-tight text-[#001b6e]">
            Berita Terbaru
        </h2>

        <div class="relative mt-6">
            <div class="w-24 h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-400 mx-auto rounded-full">
            </div>
        </div>

        <p class="text-slate-500 max-w-2xl mx-auto mt-6 text-lg leading-relaxed">
            <i class="fas fa-quote-left text-blue-200 mr-2 text-sm opacity-50"></i>
            Temukan wawasan terbaru dan progres kegiatan strategis di lingkungan
            <span class="text-[#001b6e] font-semibold">Balai Besar Wilayah Sungai Cimanuk-Cisanggarung</span>
            <i class="fas fa-quote-right text-blue-200 ml-2 text-sm opacity-50"></i>
        </p>
    </div>

    {{-- Slider Navigation --}}
    <div class="relative z-10">
        {{-- Main Slider Container --}}
        <div class="swiper newsSwiper">
            <div class="swiper-wrapper">
                @forelse ($news as $item)
                    <div class="swiper-slide h-auto">
                        <div
                            class="group bg-white/90 backdrop-blur-sm rounded-3xl shadow-[0_20px_50px_-20px_rgba(0,27,110,0.15)] hover:shadow-[0_30px_70px_-20px_rgba(0,27,110,0.25)] transition-all duration-700 overflow-hidden border border-gray-100/80 hover:border-blue-100 flex flex-col h-full relative">

                            {{-- Card Shine Effect --}}
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 pointer-events-none">
                            </div>

                            {{-- Media Container dengan Framing Premium --}}
                            <div class="relative aspect-[16/10] overflow-hidden">
                                {{-- Gambar dengan Lazy Load & Zoom Effect --}}
                                <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/default.jpg') }}"
                                    alt="{{ $item->title }}"
                                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000 ease-out"
                                    loading="lazy">

                                {{-- Elegant Gradient Overlay --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#001b6e]/80 via-[#001b6e]/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-700">
                                </div>

                                {{-- Premium Badges --}}
                                <div class="absolute top-4 left-4 flex flex-col gap-2 z-10">
                                    @if ($item->category)
                                        <span
                                            class="bg-white/95 backdrop-blur-md text-[#001b6e] text-[10px] font-bold px-4 py-1.5 rounded-full shadow-lg border border-blue-100 uppercase tracking-wider inline-flex items-center gap-1">
                                            <i class="fas fa-tag text-[8px]"></i>
                                            {{ $item->category }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Featured Badge untuk Berita Terbaru --}}
                                @if ($loop->first)
                                    <div class="absolute top-4 right-4 z-10">
                                        <span
                                            class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg inline-flex items-center gap-1">
                                            <i class="fas fa-star text-[8px]"></i>
                                            Terbaru
                                        </span>
                                    </div>
                                @endif

                                {{-- Hover Info Panel --}}
                                <div
                                    class="absolute bottom-4 left-4 right-4 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 flex justify-between items-center text-white z-10">
                                    <div
                                        class="flex items-center gap-3 text-xs font-medium bg-black/30 backdrop-blur-sm px-3 py-1.5 rounded-full">
                                        <i class="fas fa-calendar-alt text-yellow-300"></i>
                                        {{ $item->published_at?->translatedFormat('d F Y') }}
                                    </div>
                                    <div
                                        class="flex items-center gap-2 text-xs bg-black/30 backdrop-blur-sm px-3 py-1.5 rounded-full">
                                        <i class="fas fa-eye text-yellow-300"></i>
                                        <span>{{ number_format($item->views ?? 0) }} dilihat</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Content Area Premium --}}
                            <div class="p-8 flex flex-col flex-grow relative">
                                {{-- Author Section dengan Desain Lebih Menarik --}}
                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-br from-blue-50 to-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user-pen text-blue-600 text-xs"></i>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-[2px] bg-gradient-to-r from-yellow-400 to-yellow-500"></span>
                                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                                            {{ $item->author ?? 'Admin Sisda' }}
                                        </p>
                                    </div>
                                </div>

                                <h3
                                    class="text-xl font-bold text-[#001b6e] mb-4 line-clamp-2 leading-snug group-hover:text-blue-600 transition-colors relative">
                                    <span
                                        class="absolute -left-2 top-0 w-1 h-8 bg-gradient-to-b from-yellow-400 to-yellow-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                    {{ $item->title }}
                                </h3>

                                <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 mb-6">
                                    {{ Str::limit(strip_tags($item->content), 120) }}
                                </p>

                                {{-- Action Button dengan Desain Premium --}}
                                <div class="mt-auto pt-6 border-t border-gray-100 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-clock text-yellow-400 text-xs"></i>
                                        <span
                                            class="text-[10px] font-medium text-slate-400">{{ $item->created_at->diffForHumans() }}</span>
                                    </div>

                                    <a href="{{ route('guest.news.detail', $item->id) }}"
                                        class="inline-flex items-center gap-2 text-[#001b6e] font-bold text-sm hover:text-blue-700 group/btn transition-all bg-blue-50/50 hover:bg-blue-100 px-4 py-2 rounded-full">
                                        <span>Baca Selengkapnya</span>
                                        <svg class="w-4 h-4 transform group-hover/btn:translate-x-1.5 group-hover/btn:-rotate-45 transition-all duration-300"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="swiper-slide">
                        <div class="col-span-full py-20 flex flex-col items-center">
                            <div class="bg-gradient-to-br from-gray-100 to-gray-200 p-8 rounded-full mb-6 shadow-inner">
                                <i class="fas fa-newspaper text-5xl text-gray-400"></i>
                            </div>
                            <p class="text-slate-400 font-medium italic mb-2">Belum ada berita yang dipublikasikan saat
                                ini.</p>
                            <p class="text-slate-300 text-sm">Silakan kunjungi kembali nanti untuk informasi terbaru</p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Custom Navigation Buttons --}}
            <div class="flex items-center justify-center gap-4 mt-12">
                <button
                    class="swiper-button-prev-custom w-12 h-12 rounded-full bg-white shadow-lg hover:bg-blue-50 transition-all duration-300 flex items-center justify-center group">
                    <i class="fas fa-chevron-left text-blue-600 group-hover:-translate-x-1 transition-transform"></i>
                </button>
                <div class="swiper-pagination-custom !relative !w-auto !bottom-0 flex gap-2"></div>
                <button
                    class="swiper-button-next-custom w-12 h-12 rounded-full bg-white shadow-lg hover:bg-blue-50 transition-all duration-300 flex items-center justify-center group">
                    <i class="fas fa-chevron-right text-blue-600 group-hover:translate-x-1 transition-transform"></i>
                </button>
            </div>

            {{-- Progress Bar --}}
            <div class="swiper-progress-bar mt-8 w-full h-1 bg-gray-200 rounded-full overflow-hidden">
                <div
                    class="swiper-progress-fill h-full bg-gradient-to-r from-blue-600 to-yellow-400 rounded-full transition-all duration-300">
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Navigation dengan Efek Premium --}}
   <div class="text-center mt-20 relative z-10">
        <a href="{{ route('guest.beritabalai') }}"
            class="inline-flex items-center gap-3 px-10 py-4 bg-gradient-to-r from-[#001b6e] to-blue-700 text-white rounded-full font-bold shadow-xl shadow-blue-900/30 hover:shadow-2xl hover:shadow-blue-900/40 hover:-translate-y-1 transition-all duration-300 active:scale-95 group relative overflow-hidden">
            <span
                class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-yellow-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
            <span class="relative z-10 flex items-center gap-3">
                Lihat Semua Berita
                <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
            </span>
        </a>
    </div>
</section>

{{-- Swiper CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

{{-- Swiper JS --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const swiper = new Swiper('.newsSwiper', {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            speed: 800,

            // Responsive breakpoints
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 24,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 24,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 24,
                },
            },

            // Pagination
            pagination: {
                el: '.swiper-pagination-custom',
                clickable: true,
                renderBullet: function(index, className) {
                    return '<span class="' + className +
                        ' w-3 h-3 bg-blue-200 rounded-full transition-all duration-300 hover:bg-blue-400"></span>';
                },
            },

            // Navigation
            navigation: {
                nextEl: '.swiper-button-next-custom',
                prevEl: '.swiper-button-prev-custom',
            },

            // Effect
            effect: 'slide',

            // Auto height
            autoHeight: false,

            // Keyboard control
            keyboard: {
                enabled: true,
                onlyInViewport: true,
            },

            // Mousewheel control (optional)
            mousewheel: {
                enabled: false, // Set to true if you want mousewheel control
            },

            // Progress bar
            on: {
                init: function() {
                    updateProgressBar(this);
                },
                slideChange: function() {
                    updateProgressBar(this);
                },
                autoplayTimeLeft: function(swiper, timeLeft, percentage) {
                    updateProgressBar(swiper, percentage);
                }
            }
        });

        // Fungsi untuk update progress bar
        function updateProgressBar(swiper, percentage = null) {
            const progressFill = document.querySelector('.swiper-progress-fill');
            if (progressFill) {
                if (percentage !== null) {
                    // Update berdasarkan waktu autoplay
                    progressFill.style.width = (percentage * 100) + '%';
                } else {
                    // Reset ke 0 saat slide berganti
                    progressFill.style.width = '0%';

                    // Animasi progress bar
                    if (swiper.autoplay?.running) {
                        let startTime = null;
                        const duration = swiper.params.autoplay.delay;

                        function animate(currentTime) {
                            if (!startTime) startTime = currentTime;
                            const elapsed = currentTime - startTime;
                            const progress = Math.min(elapsed / duration, 1);

                            progressFill.style.width = (progress * 100) + '%';

                            if (progress < 1) {
                                requestAnimationFrame(animate);
                            }
                        }

                        requestAnimationFrame(animate);
                    }
                }
            }
        }

        // Pause autoplay on hover
        const swiperContainer = document.querySelector('.newsSwiper');
        if (swiperContainer) {
            swiperContainer.addEventListener('mouseenter', function() {
                swiper.autoplay.stop();
            });

            swiperContainer.addEventListener('mouseleave', function() {
                swiper.autoplay.start();
            });
        }

        // Custom effect untuk bullets
        const bullets = document.querySelectorAll('.swiper-pagination-custom .swiper-pagination-bullet');
        bullets.forEach(bullet => {
            bullet.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.3)';
            });

            bullet.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
    });
</script>

<style>
    @keyframes blob {

        0%,
        100% {
            transform: translate(0, 0) scale(1);
        }

        25% {
            transform: translate(20px, -30px) scale(1.1);
        }

        50% {
            transform: translate(-20px, 20px) scale(0.9);
        }

        75% {
            transform: translate(20px, 30px) scale(1.05);
        }
    }

    @keyframes gradient {

        0%,
        100% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }
    }

    .animate-blob {
        animation: blob 15s infinite;
    }

    .animate-gradient {
        animation: gradient 6s linear infinite;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }

    .animation-delay-4000 {
        animation-delay: 4s;
    }

    /* Swiper Custom Styles */
    .swiper-pagination-custom .swiper-pagination-bullet {
        width: 12px;
        height: 12px;
        background: #bfdbfe;
        opacity: 1;
        transition: all 0.3s ease;
    }

    .swiper-pagination-custom .swiper-pagination-bullet-active {
        width: 32px;
        background: linear-gradient(to right, #3b82f6, #eab308);
        border-radius: 12px;
    }

    .swiper-button-prev-custom,
    .swiper-button-next-custom {
        transition: all 0.3s ease;
        border: 1px solid rgba(59, 130, 246, 0.1);
    }

    .swiper-button-prev-custom:hover,
    .swiper-button-next-custom:hover {
        background: linear-gradient(to right, #eff6ff, #ffffff);
        border-color: #3b82f6;
        transform: scale(1.05);
    }

    .swiper-button-prev-custom:active,
    .swiper-button-next-custom:active {
        transform: scale(0.95);
    }

    .swiper-progress-bar {
        background: rgba(59, 130, 246, 0.1);
    }

    .swiper-progress-fill {
        transition: width 0.1s linear;
        box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
    }

    /* Smooth hover effects */
    .swiper-slide {
        transition: all 0.3s ease;
    }

    .swiper-slide:hover {
        transform: translateY(-5px);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {

        .swiper-button-prev-custom,
        .swiper-button-next-custom {
            width: 40px;
            height: 40px;
        }

        .swiper-pagination-custom .swiper-pagination-bullet {
            width: 8px;
            height: 8px;
        }

        .swiper-pagination-custom .swiper-pagination-bullet-active {
            width: 24px;
        }
    }
</style>
