<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 overflow-hidden">
    <div class="mb-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-extrabold mb-5 leading-tight text-[#001b6e]">
                Link Terkait
            </h2>
            <div class="w-24 h-1.5 bg-gradient-to-r from-yellow-500 to-orange-500 mx-auto mt-4 rounded-full"></div>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Informasi instansi terkait dan layanan digital kami.</p>
        </div>

        <div class="relative px-4 sm:px-12" x-data="partnerSlider()" x-init="init()">
            <div class="overflow-hidden cursor-grab active:cursor-grabbing" @mousedown="startDrag($event)"
                @mousemove="drag($event)" @mouseup="endDrag()" @mouseleave="endDrag()" @touchstart="startDrag($event)"
                @touchmove="drag($event)" @touchend="endDrag()">

                <div class="flex transition-transform duration-1000 ease-out"
                    :style="`transform: translateX(-${currentSlide * (100 / slidesPerPage)}%)`"
                    class="will-change-transform">

                    @php
                        $logos = [
                            ['src' => 'sumberair.png', 'link' => 'https://www.dsdan.go.id/'],
                            ['src' => 'bappenas.png', 'link' => 'https://www.bappenas.go.id/'],
                            ['src' => 'bmkg-logo.png', 'link' => 'https://www.bmkg.go.id/'],
                            ['src' => 'sih.png', 'link' => 'https://sih3.wscimancis.id/'],
                            ['src' => 'sika.png', 'link' => 'https://sihka.sda.pu.go.id/'],
                            ['src' => 'sitkps.png', 'link' => 'https://tkpsda2025.sistemsda.com/'],
                            ['src' => 'hathi.png', 'link' => 'https://hathi.id/'],
                            ['src' => 'bnpb.png', 'link' => 'https://www.bnpb.go.id/'],
                            ['src' => 'knibb.png', 'link' => 'https://knibbinacold.com/'],
                        ];
                    @endphp

                    @foreach ($logos as $logo)
                        <div :style="`width: ${100 / slidesPerPage}%`" class="flex-shrink-0 px-2 sm:px-4">
                            <div class="group relative">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-2xl opacity-0 group-hover:opacity-10 transition-opacity duration-500 blur-xl">
                                </div>
                                <div
                                    class="relative aspect-square bg-white rounded-2xl shadow-md flex items-center justify-center p-6 border border-gray-100 group-hover:shadow-xl group-hover:-translate-y-2 transition-all duration-500">
                                    <img src="{{ asset('images/' . $logo['src']) }}" alt="Partner"
                                        class="max-h-full max-w-full transition-all duration-500">
                                    <a href="{{ $logo['link'] }}" target="_blank" class="absolute inset-0 z-10"></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <button @click="prevSlide"
                class="absolute left-0 top-1/2 -translate-y-1/2 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-orange-50 transition-all z-20 focus:outline-none">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button @click="nextSlide"
                class="absolute right-0 top-1/2 -translate-y-1/2 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-orange-50 transition-all z-20 focus:outline-none">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>

    <div class="flex justify-center mt-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8 max-w-4xl w-full">
            <div
                class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow">
                <div id="stat-today" class="text-3xl sm:text-4xl font-black text-green-600">0</div>
                <div class="text-xs sm:text-sm text-gray-500 font-bold uppercase mt-2">Pengunjung Hari Ini</div>
            </div>

            <div
                class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow">
                <div id="stat-total" class="text-3xl sm:text-4xl font-black text-orange-600">0</div>
                <div class="text-xs sm:text-sm text-gray-500 font-bold uppercase mt-2">Total Pengunjung</div>
            </div>

            <div
                class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow relative overflow-hidden">
                <div class="absolute top-3 right-3">
                    <span class="relative flex h-3 w-3">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                    </span>
                </div>

                <div id="stat-online" class="text-3xl sm:text-4xl font-black text-blue-600">0</div>
                <div class="text-xs sm:text-sm text-gray-500 font-bold uppercase mt-2">Pengunjung Online</div>
            </div>
        </div>
    </div>

</section>

<script src="//unpkg.com/alpinejs" defer></script>

<script>
    function partnerSlider() {
        return {
            currentSlide: 0,
            totalItems: {{ count($logos) }},
            slidesPerPage: 5,
            autoplayInterval: null,
            startX: 0,
            isDragging: false,

            init() {
                this.updateSlidesPerPage();
                window.addEventListener('resize', () => this.updateSlidesPerPage());
                this.startAutoplay();
            },

            updateSlidesPerPage() {
                if (window.innerWidth < 640) this.slidesPerPage = 2;
                else if (window.innerWidth < 1024) this.slidesPerPage = 3;
                else this.slidesPerPage = 5;
            },

            nextSlide() {
                const maxSlide = this.totalItems - this.slidesPerPage;
                if (this.currentSlide >= maxSlide) {
                    this.currentSlide = 0;
                } else {
                    this.currentSlide++;
                }
            },

            prevSlide() {
                if (this.currentSlide <= 0) {
                    this.currentSlide = this.totalItems - this.slidesPerPage;
                } else {
                    this.currentSlide--;
                }
            },

            startAutoplay() {
                this.stopAutoplay();
                this.autoplayInterval = setInterval(() => this.nextSlide(), 5000);
            },

            stopAutoplay() {
                if (this.autoplayInterval) clearInterval(this.autoplayInterval);
            },

            startDrag(e) {
                this.isDragging = true;
                this.startX = e.pageX || e.touches[0].pageX;
                this.stopAutoplay();
            },
            drag(e) {
                if (!this.isDragging) return;
                const x = e.pageX || e.touches[0].pageX;
                const walk = x - this.startX;
                if (Math.abs(walk) > 50) {
                    if (walk > 0) this.prevSlide();
                    else this.nextSlide();
                    this.isDragging = false;
                }
            },
            endDrag() {
                this.isDragging = false;
                this.startAutoplay();
            }
        }
    }


    async function updateOnlineStats() {
        try {
            const response = await fetch("{{ url('guest/stats') }}");
            const data = await response.json();

            document.getElementById('stat-today').innerText = data.today;
            document.getElementById('stat-total').innerText = data.total;
            document.getElementById('stat-online').innerText = data.online;

        } catch (error) {
            console.error("Gagal memperbarui statistik:", error);
        }
    }

    document.addEventListener('DOMContentLoaded', updateOnlineStats);

    setInterval(updateOnlineStats, 30000);
</script>
