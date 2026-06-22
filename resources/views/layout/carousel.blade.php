<section class="relative pt-0 mt-10">
    <div class="max-w-[90rem] mx-auto px-4">
        <div
            class="swiper mainSwiper h-[500px] md:h-[600px] rounded-[2.5rem] md:rounded-[4rem] overflow-hidden shadow-[0_20px_50px_rgba(0,27,110,0.2)]">
            <div class="swiper-wrapper">

                @forelse($banners as $banner)
                    <div class="swiper-slide relative overflow-hidden">
                        <img src="{{ asset('storage/' . $banner->image) }}"
                            class="absolute inset-0 w-full h-full object-cover transform scale-105 transition-transform duration-[5000ms]"
                            alt="{{ $banner->title }}" loading="lazy">

                        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/60"></div>

                        <div class="relative z-10 h-full flex items-center justify-center text-center px-6">
                            <div class="max-w-3xl">
                                @if ($banner->title)
                                    <span
                                        class="inline-block text-yellow-400 font-bold tracking-[0.3em] uppercase text-[10px] md:text-xs mb-3 animate__animated animate__fadeInDown">

                                    </span>

                                    <h2
                                        class="text-3xl md:text-5xl font-extrabold text-white mb-4 leading-tight tracking-tight animate__animated animate__fadeInUp">
                                        {{ $banner->title }}
                                    </h2>
                                @endif

                                @if ($banner->description)
                                    <div class="flex justify-center">
                                        <p
                                            class="text-sm md:text-lg text-slate-200 mb-8 leading-relaxed max-w-xl font-light animate__animated animate__fadeInUp animate__delay-1s">
                                            {{ $banner->description }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="swiper-slide relative">
                        <div class="absolute inset-0 bg-[#001b6e] flex flex-col items-center justify-center text-white">
                            <i data-lucide="image-off" class="w-10 h-10 mb-5 opacity-20"></i>
                            <p class="font-medium tracking-widest uppercase">Belum ada banner aktif</p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- <div
                class="swiper-button-next !w-12 !h-12 !bg-white/10 hover:!bg-white/20 !backdrop-blur-md !rounded-full !after:text-sm transition-all !right-6 md:!right-10">
            </div>
            <div
                class="swiper-button-prev !w-12 !h-12 !bg-white/10 hover:!bg-white/20 !backdrop-blur-md !rounded-full !after:text-sm transition-all !left-6 md:!left-10">
            </div>
            <div class="swiper-pagination !bottom-10"></div> --}}
        </div>
    </div>
</section>
