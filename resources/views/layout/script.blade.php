@push('scripts')

<script>
            lucide.createIcons();
            // Inisialisasi Swiper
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

            // Logic untuk navbar scroll effect
            const navbar = document.getElementById('main-nav');
            const navContainer = document.getElementById('nav-container');
            const carouselHeight = document.querySelector('.mainSwiper').offsetHeight;
            const scrollThreshold = carouselHeight * 0.7; // 70% tinggi carousel

            function updateNavbar() {
                const scrollPosition = window.scrollY;

                if (scrollPosition > scrollThreshold) {
                    // Saat di-scroll, navbar berubah menjadi solid
                    navbar.classList.remove('navbar-transparent', 'navbar-text-white');
                    navbar.classList.add('navbar-scrolled', 'navbar-text-dark');
                    navContainer.classList.remove('nav-container-transparent');
                    navContainer.classList.add('nav-container-solid');
                } else {
                    // Saat di atas carousel, navbar transparan
                    navbar.classList.remove('navbar-scrolled', 'navbar-text-dark');
                    navbar.classList.add('navbar-transparent', 'navbar-text-white');
                    navContainer.classList.remove('nav-container-solid');
                    navContainer.classList.add('nav-container-transparent');
                }
            }

            // Panggil fungsi saat scroll dan saat load
            window.addEventListener('scroll', updateNavbar);
            window.addEventListener('load', updateNavbar);

            // Galeri logic (sama seperti sebelumnya)
            const items = document.querySelectorAll('.gallery-item');
            const pageIndicators = document.querySelectorAll('.page-indicator');
            const itemsPerPage = 3;
            let currentPage = 0;
            const totalPages = Math.ceil(items.length / itemsPerPage);
            let autoSlide;

            function renderGallery() {
                // Sembunyikan semua item
                items.forEach((item, index) => {
                    item.classList.add('hidden');
                    item.classList.remove('animate-fadeIn');
                });

                // Tampilkan item untuk halaman saat ini
                const start = currentPage * itemsPerPage;
                const end = start + itemsPerPage;

                for (let i = start; i < end && i < items.length; i++) {
                    setTimeout(() => {
                        items[i].classList.remove('hidden');
                        items[i].classList.add('animate-fadeIn');
                    }, (i - start) * 100);
                }

                // Update indikator halaman
                pageIndicators.forEach((indicator, index) => {
                    if (index === currentPage) {
                        indicator.classList.add('bg-[#001b6e]', 'scale-125');
                        indicator.classList.remove('bg-slate-300', 'hover:bg-slate-400');
                    } else {
                        indicator.classList.remove('bg-[#001b6e]', 'scale-125');
                        indicator.classList.add('bg-slate-300', 'hover:bg-slate-400');
                    }
                });

                document.getElementById('currentPage').textContent = currentPage + 1;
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
                autoSlide = setInterval(nextSlide, 5000);
            }

            function resetAutoSlide() {
                clearInterval(autoSlide);
                startAutoSlide();
            }

            // Event listeners untuk galeri
            if (document.getElementById('nextBtn')) {
                document.getElementById('nextBtn').addEventListener('click', () => {
                    nextSlide();
                    resetAutoSlide();
                });

                document.getElementById('prevBtn').addEventListener('click', () => {
                    prevSlide();
                    resetAutoSlide();
                });

                pageIndicators.forEach((indicator, index) => {
                    indicator.addEventListener('click', () => {
                        goToPage(index);
                    });
                });

                items.forEach(item => {
                    item.addEventListener('mouseenter', () => {
                        clearInterval(autoSlide);
                    });

                    item.addEventListener('mouseleave', () => {
                        resetAutoSlide();
                    });
                });

                // Tambahkan animasi CSS
                const style = document.createElement('style');
                style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fadeIn {
                animation: fadeIn 0.5s ease-out forwards;
            }
            `;
                document.head.appendChild(style);

                // Inisialisasi
                renderGallery();
                startAutoSlide();


            }

            const scrollBtn = document.getElementById('scrollToTop');

            window.addEventListener('scroll', () => {
                if (window.scrollY > 400) {
                    scrollBtn.classList.remove('hidden');
                    scrollBtn.classList.add('opacity-100');
                } else {
                    scrollBtn.classList.add('hidden');
                }
            });

            scrollBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        </script>

@endpush