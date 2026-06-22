<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BBWS Cimanuk-Cisanggarung</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-pupr.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .swiper-button-next,
        .swiper-button-prev {
            color: white;
        }

        .swiper-pagination-bullet-active {
            background: #f0ad4e !important;
        }

        .navbar-transparent {
            background-color: transparent !important;
        }

        .navbar-scrolled {
            background-color: transparent !important;
            margin-top: 0.4rem !important;
        }

        .navbar-text-white .nav-link,
        .navbar-text-white .nav-logo-text h1,
        .navbar-text-white .nav-logo-text p,
        .navbar-text-white .nav-logo-text {
            color: white !important;
        }

        .navbar-text-dark .nav-link,
        .navbar-text-dark .nav-logo-text h1,
        .navbar-text-dark .nav-logo-text p,
        .navbar-text-dark .nav-logo-text {
            color: #001b6e !important;
        }


        .nav-container-transparent {
            background-color: rgba(255, 255, 255, 0.1) !important;

            border: px solid rgba(255, 255, 255, 0.2) !important;
        }

        .nav-container-solid {
            background-color: rgba(255, 255, 255, 0.95) !important;

            border: 1px solid rgba(0, 0, 0, 0.1) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .background-container {
            position: relative;
            z-index: 0;
        }

        .background-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            background-image: url('{{ asset('images/bg-web.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            opacity: 0.2;
            z-index: -1;
        }

        @keyframes float-whatsapp {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            30% {
                transform: translateY(-8px) rotate(2deg);
            }

            60% {
                transform: translateY(-4px) rotate(-1deg);
            }
        }

        @keyframes ping-slow {
            0% {
                transform: scale(1);
                opacity: 0.8;
            }

            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        @keyframes gradient-border {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 200% 50%;
            }
        }

        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-float-whatsapp {
            animation: float-whatsapp 3s ease-in-out infinite;
        }

        .animate-ping-slow {
            animation: ping-slow 2s ease-out infinite;
        }

        .animate-gradient-border {
            animation: gradient-border 2s linear infinite;
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.5s ease-out forwards;
        }

        .ease-out-expo {
            transition-timing-function: cubic-bezier(0.19, 1, 0.22, 1);
        }

        @media (max-width: 640px) {
            .animate-float-whatsapp {
                animation: float-whatsapp 4s ease-in-out infinite;
            }
        }
    </style>
</head>

<body class="bg-slate-50 font-sans antialiased text-slate-900">
    <div class="background-container">
        <!-- Navbar -->
        @include('layout.navbar')

        <!-- Carousel Section -->
        @include('layout.carousel')
        <section class="max-w-7xl mx-auto px-6 -mt-16 relative z-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                @forelse($hotNews as $news)
                    <div
                        class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 border border-slate-100 flex flex-col h-[400px]">

                        <div class="relative h-44 overflow-hidden">
                            <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" loading ="lazy"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>

                            <div class="absolute top-4 left-4">
                                <div
                                    class="flex items-center gap-1.5 bg-[#EFB800] backdrop-blur-sm text-[10px] text-white font-bold px-3 py-1 rounded-full shadow-sm">
                                    <span>HOT NEWS</span>
                                    <i data-lucide="flame" class="w-3 h-3 text-red-500 fill-current animate-pulse"></i>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 flex flex-col flex-grow">
                            <div
                                class="flex items-center gap-2 text-[#EFB800] text-[11px] font-bold mb-3 uppercase tracking-wide">
                                <i data-lucide="calendar" class="w-3 h-3"></i>
                                {{ \Carbon\Carbon::parse($news->created_at)->format('d M Y') }}
                            </div>

                            <h3
                                class="text-lg font-bold text-slate-800 leading-snug mb-3 line-clamp-2 group-hover:text-[#001b6e] transition-colors">
                                {{ $news->title }}
                            </h3>

                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                {{ Str::limit(strip_tags($news->content), 110) }}
                            </p>

                            <div class="mt-auto pt-4 flex items-center justify-between border-t border-slate-50">
                                <a href="{{ route('guest.news.detail', $news->id) }}"
                                    class="inline-flex items-center gap-1 text-[#001b6e] font-bold text-xs group-hover:gap-2 transition-all">
                                    Baca Selengkapnya
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#EFB800]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-3 text-center py-16 bg-white/50 rounded-2xl border border-dashed border-slate-200">
                        <p class="text-slate-400 text-sm italic">Belum ada berita hangat saat ini.</p>
                    </div>
                @endforelse

            </div>
        </section>

        {{-- abaout section --}}
        <section class="pt-10">
            @include('layout.about')
        </section>

        {{-- video section --}}
        @include('layout.vidio')

        {{-- box grid galeri kegiatan --}}
        @include('layout.news', ['news' => $latestNews])

        {{-- infrastruktur section --}}
        @include('layout.infrastruktur')

        @include('layout.linkterkait')

        <footer class="bg-slate-900 text-slate-300 py-10 mt-20">
            @include('layout.footer')
        </footer>

        <!-- Floating WhatsApp dengan efek glassmorphism dan animasi -->
        <a href="https://wa.me/628131561737" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp"
            class="group fixed bottom-6 right-6 z-[9999] flex items-center justify-center w-16 h-16 md:w-18 md:h-18 rounded-full shadow-2xl
           transition-all duration-500 ease-out-expo hover:scale-110 hover:rotate-12 active:scale-95
           before:absolute before:inset-0 before:rounded-full before:bg-gradient-to-br
           before:from-green-400 before:via-green-500 before:to-emerald-600
           before:opacity-90 before:transition-all before:duration-500
           hover:before:opacity-100 hover:before:from-green-500 hover:before:via-emerald-500 hover:before:to-green-600
           after:absolute after:inset-0 after:rounded-full after:bg-white/20 after:blur-sm
           hover:shadow-[0_0_40px_rgba(72,187,120,0.6)]
           animate-float-whatsapp">

            <!-- Pulsing ring effect -->
            <div class="absolute inset-0 rounded-full border-2 border-white/30 animate-ping-slow"></div>

            <!-- Inner glow -->
            <div class="absolute inset-2 rounded-full bg-gradient-to-br from-white/20 to-transparent"></div>

            <!-- WhatsApp Icon -->
            <div class="relative z-10 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-8 h-8 md:w-9 md:h-9 text-white filter drop-shadow-lg transition-transform duration-300 group-hover:scale-110"
                    fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12.04 2C6.58 2 2.13 6.44 2.13 11.9c0 1.93.5 3.82 1.45 5.5L2 22l4.75-1.25a9.87 9.87 0 0 0 5.29 1.5h.01c5.46 0 9.91-4.44 9.91-9.9S17.5 2 12.04 2Zm5.74 14.5c-.24.67-1.18 1.23-1.92 1.39-.51.1-1.16.18-3.74-.78-3.3-1.25-5.44-4.7-5.61-4.93-.16-.23-1.33-1.77-1.33-3.38 0-1.6.83-2.38 1.13-2.7.3-.33.66-.41.88-.41.22 0 .44 0 .63.01.2.01.47-.08.74.56.27.65.9 2.25.98 2.41.08.16.13.36.02.58-.11.23-.17.36-.33.56-.16.2-.35.45-.5.6-.16.16-.33.33-.14.65.19.33.86 1.42 1.85 2.3 1.27 1.13 2.34 1.48 2.67 1.64.33.16.52.13.71-.08.19-.2.82-.95 1.04-1.27.22-.33.44-.27.74-.16.3.11 1.9.9 2.22 1.06.33.16.55.25.63.39.08.14.08.82-.16 1.49Z" />
                </svg>
            </div>

            <!-- Notification badge -->
            <div
                class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-red-500 border-2 border-white
                flex items-center justify-center animate-pulse">
                <span class="text-xs font-bold text-white">1</span>
            </div>

            <!-- Tooltip -->
            <div
                class="absolute right-20 bottom-1/2 transform translate-y-1/2 px-4 py-2 bg-gray-900/90 backdrop-blur-sm
                text-white text-sm font-semibold rounded-lg whitespace-nowrap opacity-0 invisible
                group-hover:opacity-100 group-hover:visible transition-all duration-300
                after:absolute after:top-1/2 after:right-[-6px] after:transform after:-translate-y-1/2
                after:border-l-8 after:border-y-4 after:border-transparent after:border-l-gray-900/90">
                Hubungi Kami via WhatsApp
            </div>
        </a>

        <!-- Scroll To Top dengan efek modern -->
        <button id="scrollToTop" aria-label="Scroll ke atas"
            class="group hidden fixed bottom-28 right-6 z-[9998] w-14 h-14 md:w-15 md:h-15 rounded-full shadow-xl
           transition-all duration-500 ease-out-expo hover:-translate-y-2 active:scale-95
           before:absolute before:inset-0 before:rounded-full before:bg-gradient-to-br
           before:from-[#001b6e] before:via-[#0030c5] before:to-[#001b6e]
           before:opacity-90 before:transition-all before:duration-500
           hover:before:opacity-100 hover:before:from-[#0026b3] hover:before:via-[#0040ff] hover:before:to-[#0026b3]
           after:absolute after:inset-0 after:rounded-full after:bg-white/10 after:blur-sm
           hover:shadow-[0_0_30px_rgba(0,27,110,0.5)]
           animate-fade-in-up">

            <!-- Animated border -->
            <div
                class="absolute inset-0 rounded-full border-2 border-transparent
                bg-gradient-to-r from-[#EFB800] via-white to-[#EFB800] bg-[length:200%_100%]
                animate-gradient-border">
            </div>

            <!-- Inner container -->
            <div class="absolute inset-1 rounded-full bg-gradient-to-br from-[#001b6e] to-[#0026b3]"></div>

            <!-- Arrow icon -->
            <div class="relative z-10 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6 md:w-7 md:h-7 text-white transition-all duration-300
                    group-hover:-translate-y-1 group-active:translate-y-0"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                </svg>

                <!-- Hover arrow -->
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="absolute w-6 h-6 md:w-7 md:h-7 text-white/50 transition-all duration-300
                    opacity-0 group-hover:opacity-100 group-hover:-translate-y-3"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                </svg>
            </div>

            <!-- Tooltip -->
            <div.
                class="absolute right-20 bottom-1/2 transform translate-y-1/2 px-4 py-2 bg-gray-900/90 backdrop-blur-sm
                text-white text-sm font-semibold rounded-lg whitespace-nowrap opacity-0 invisible
                group-hover:opacity-100 group-hover:visible transition-all duration-300
                after:absolute after:top-1/2 after:right-[-6px] after:transform after:-translate-y-1/2
                after:border-l-8 after:border-y-4 after:border-transparent after:border-l-gray-900/90">
                Kembali ke Atas
            </div.>
        </button>


        @if ($gratifikasi && $gratifikasi->is_active)
            <div id="gratifikasiModal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4">
                <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"
                    onclick="closeGratifikasiModal()"></div>

                <div class="relative max-w-4xl w-full flex justify-center transform transition-all">
                    <button onclick="closeGratifikasiModal()"
                        class="absolute -top-4 -right-4 z-[10000] text-white bg-rose-600 hover:bg-rose-700 rounded-full p-2 shadow-xl transition-all active:scale-95">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                            <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div class="bg-white p-2 rounded-2xl shadow-2xl overflow-hidden">
                        <img src="{{ asset('storage/' . $gratifikasi->image) }}"
                            class="max-w-full h-auto max-h-[85vh] object-contain block rounded-xl"
                            alt="Anti Gratifikasi" loading="lazy">
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(() => {
                        const modal = document.getElementById('gratifikasiModal');
                        if (modal) {
                            modal.classList.remove('hidden');
                            modal.classList.add('flex');
                            document.body.style.overflow = 'hidden';
                        }
                    }, 1000);
                });

                function closeGratifikasiModal() {
                    const modal = document.getElementById('gratifikasiModal');
                    if (modal) {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                        document.body.style.overflow = 'auto';
                    }
                }
            </script>
        @endif

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            lucide.createIcons();
            const swiper = new Swiper('.mainSwiper', {
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
            });

            // 2. Logic untuk Navbar Scroll Effect
            const navbar = document.getElementById('main-nav');
            const navContainer = document.getElementById('nav-container');
            const carouselElement = document.querySelector('.mainSwiper');

            function updateNavbar() {
                if (!navbar || !carouselElement) return;
                const scrollPosition = window.scrollY;
                const carouselHeight = carouselElement.offsetHeight;
                const scrollThreshold = carouselHeight * 0.7;

                if (scrollPosition > scrollThreshold) {
                    navbar.classList.remove('navbar-transparent', 'navbar-text-white');
                    navbar.classList.add('navbar-scrolled', 'navbar-text-dark');
                    if (navContainer) {
                        navContainer.classList.remove('nav-container-transparent');
                        navContainer.classList.add('nav-container-solid');
                    }
                } else {
                    navbar.classList.remove('navbar-scrolled', 'navbar-text-dark');
                    navbar.classList.add('navbar-transparent', 'navbar-text-white');
                    if (navContainer) {
                        navContainer.classList.remove('nav-container-solid');
                        navContainer.classList.add('nav-container-transparent');
                    }
                }
            }
            window.addEventListener('scroll', updateNavbar);
            window.addEventListener('load', updateNavbar);

            // 3. Logic Galeri & Pagination
            const items = document.querySelectorAll('.gallery-item');
            const pageIndicators = document.querySelectorAll('.page-indicator');
            const itemsPerPage = 3;
            let currentPage = 0;
            const totalPages = Math.ceil(items.length / itemsPerPage);
            let autoSlide;

            function renderGallery() {
                items.forEach((item) => {
                    item.classList.add('hidden');
                    item.classList.remove('animate-fadeIn');
                });

                const start = currentPage * itemsPerPage;
                const end = start + itemsPerPage;

                for (let i = start; i < end && i < items.length; i++) {
                    setTimeout(() => {
                        items[i].classList.remove('hidden');
                        items[i].classList.add('animate-fadeIn');
                    }, (i - start) * 100);
                }

                pageIndicators.forEach((indicator, index) => {
                    if (index === currentPage) {
                        indicator.classList.add('bg-[#001b6e]', 'scale-125');
                        indicator.classList.remove('bg-slate-300', 'hover:bg-slate-400');
                    } else {
                        indicator.classList.remove('bg-[#001b6e]', 'scale-125');
                        indicator.classList.add('bg-slate-300', 'hover:bg-slate-400');
                    }
                });

                const currentPageElement = document.getElementById('currentPage');
                if (currentPageElement) currentPageElement.textContent = currentPage + 1;
            }

            function nextSlide() {
                currentPage = (currentPage + 1) % totalPages;
                renderGallery();
            }

            function prevSlide() {
                currentPage = (currentPage - 1 + totalPages) % totalPages;
                renderGallery();
            }

            function goToPage(page) {
                currentPage = page;
                renderGallery();
                resetAutoSlide();
            }

            function startAutoSlide() {
                if (items.length > itemsPerPage) {
                    autoSlide = setInterval(nextSlide, 5000);
                }
            }

            function resetAutoSlide() {
                clearInterval(autoSlide);
                startAutoSlide();
            }

            const nextBtn = document.getElementById('nextBtn');
            const prevBtn = document.getElementById('prevBtn');

            if (nextBtn) nextBtn.addEventListener('click', () => {
                nextSlide();
                resetAutoSlide();
            });
            if (prevBtn) prevBtn.addEventListener('click', () => {
                prevSlide();
                resetAutoSlide();
            });

            pageIndicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => goToPage(index));
            });

            function toggleSidebar() {
                const sidebar = document.querySelector('aside');
                const overlay = document.getElementById('sidebar-overlay');
                if (sidebar) sidebar.classList.toggle('sidebar-open');
                if (overlay) overlay.classList.toggle('hidden');
            }

            function toggleDropdown(menuId, arrowId) {
                const menu = document.getElementById(menuId);
                const arrow = document.getElementById(arrowId);
                if (menu) {
                    menu.classList.toggle('hidden');
                    menu.classList.toggle('block');
                }
                if (arrow) arrow.classList.toggle('rotate-180');
            }

            document.addEventListener('keydown', function(e) {
                if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                    e.preventDefault();
                    const searchInput = document.querySelector('input[placeholder*="Cari"]');
                    if (searchInput) searchInput.focus();
                }
            });

            const scrollBtn = document.getElementById('scrollToTop');
            window.addEventListener('scroll', () => {
                if (!scrollBtn) return;
                if (window.scrollY > 400) {
                    scrollBtn.classList.remove('hidden');
                    scrollBtn.classList.add('opacity-100');
                } else {
                    scrollBtn.classList.add('hidden');
                    scrollBtn.classList.remove('opacity-100');
                }
            });

            if (scrollBtn) {
                scrollBtn.addEventListener('click', () => {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            const style = document.createElement('style');
            style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn { animation: fadeIn 0.5s ease-out forwards; }
    `;
            document.head.appendChild(style);
            renderGallery();
            startAutoSlide();
        </script>
    </div>
</body>

</html>
