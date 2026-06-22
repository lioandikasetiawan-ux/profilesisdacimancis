<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<div x-data="{ open: false, imgSrc: '', title: '' }"
    x-effect="open ? document.body.classList.add('overflow-hidden') : document.body.classList.remove('overflow-hidden')"
    class="relative py-10 overflow-hidden">

    <div class="text-center mb-10 px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold mb-5 leading-tight text-[#001b6e]">
            Infrastruktur Unggulan
        </h2>
        <div class="w-20 h-1.5 bg-gradient-to-r from-yellow-600 to-yellow-300 mx-auto rounded-full mb-6"></div>
        <p class="text-gray-500 max-w-2xl mx-auto text-sm md:text-base leading-relaxed">
            Menampilkan galeri infrastruktur terpilih BBWS Cimanuk Cisanggarung.
        </p>
    </div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative">
        <div class="swiper myInfraSwiper">
            <div class="swiper-wrapper">
                @forelse($infrastrukturGalleries as $item)
                    <div class="swiper-slide pb-16">
                        <div @click="open = true; imgSrc = '{{ asset('storage/' . $item->image) }}'; title = '{{ $item->title }}'"
                            class="group relative aspect-[4/3] overflow-hidden rounded-[2rem] shadow-lg hover:shadow-2xl transition-all duration-700 bg-white cursor-pointer mx-1">

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-700 z-10 flex flex-col justify-end p-8">
                                <p
                                    class="text-white text-xl font-bold transform translate-y-6 group-hover:translate-y-0 transition-transform duration-700">
                                    {{ $item->title }}
                                </p>
                                <div
                                    class="w-10 h-1 bg-cyan-400 mt-3 rounded-full transform scale-x-0 group-hover:scale-x-100 transition-transform duration-700 origin-left">
                                </div>
                            </div>

                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-[1.5s] ease-out">
                        </div>
                    </div>
                @empty
                    <div class="swiper-slide py-20 text-center w-full">
                        <p class="text-gray-400 italic font-medium">Tidak ada data infrastruktur yang di-pin untuk
                            ditampilkan.</p>
                    </div>
                @endforelse
            </div>
            <div class="swiper-pagination"></div>
        </div>

        {{-- Navigasi --}}
        <button
            class="swiper-prev-btn absolute left-2 top-1/2 -translate-y-1/2 z-30 flex items-center justify-center w-14 h-14 rounded-full bg-white/10 backdrop-blur-xl text-white transition-all duration-500 hover:bg-blue-600 shadow-2xl border border-white/5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        <button
            class="swiper-next-btn absolute right-2 top-1/2 -translate-y-1/2 z-30 flex items-center justify-center w-14 h-14 rounded-full bg-white/10 backdrop-blur-xl text-white transition-all duration-500 hover:bg-blue-600 shadow-2xl border border-white/5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>

    {{-- Lightbox Modal --}}
    <div x-show="open" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/95 p-4"
        style="display: none;" @click="open = false" x-cloak>
        <div class="relative flex flex-col items-center max-w-5xl w-full">
            <img :src="imgSrc"
                class="max-w-full max-h-[80vh] rounded-2xl shadow-2xl object-contain border border-white/10">
            <p x-text="title" class="text-white mt-8 text-xl font-semibold text-center"></p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const galleriesCount = {{ count($infrastrukturGalleries) }};

        const infraSwiper = new Swiper(".myInfraSwiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            centeredSlides: galleriesCount === 1,
            loop: galleriesCount > 1,
            autoplay: galleriesCount > 1 ? {
                delay: 4000,
                disableOnInteraction: false,
            } : false,
            speed: 1200,
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 30
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 40
                },
            },
        });

        if (galleriesCount <= 1) {
            document.querySelector('.swiper-prev-btn').style.display = 'none';
            document.querySelector('.swiper-next-btn').style.display = 'none';
            document.querySelector('.swiper-pagination').style.display = 'none';
        }
    });
</script>
