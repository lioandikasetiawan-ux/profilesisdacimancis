<section class="max-w-7xl mx-auto px-4 pt-20">
    <div class="text-center mb-16">
        <h3 class="text-3xl md:text-4xl font-extrabold mb-5 leading-tight text-[#001b6e]">
            Kenalan
            <span class="text-yellow-600">Yuk</span>
        </h3>

        <p class="text-gray-600 max-w-3xl mx-auto text-lg">
            Temukan informasi lengkap tentang Balai Besar Wilayah Sungai Cimanuk Cisanggarung
            melalui kumpulan video dokumenter dan edukatif berikut.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8">
            @if ($pinnedVideo)
                <div class="video-player-container">
                    <div class="aspect-video relative">
                        <iframe id="main-video" class="w-full h-full rounded-2xl"
                            src="https://www.youtube.com/embed/{{ $pinnedVideo->getYoutubeId() }}"
                            title="{{ $pinnedVideo->title }}" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>

                        <div
                            class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6 rounded-b-2xl">
                            <h5 id="main-video-title" class="text-sm md:text-xl font-bold text-white line-clamp-2">
                                {{ $pinnedVideo->title }}
                            </h5>

                            <div class="flex items-center mt-2 text-gray-300">
                                <span class="text-sm"><i class="fas fa-calendar mr-1"></i>
                                    {{ \Carbon\Carbon::parse($pinnedVideo->published_at)->diffForHumans() }}</span>
                                <span class="mx-2">•</span>
                                <span class="text-sm"><i class="fas fa-user mr-1"></i> {{ $pinnedVideo->author }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-0 p-6 bg-white rounded-2xl shadow-lg">
                    <h4 class="font-bold text-lg text-[#001b6e] mb-3 border-b pb-2">Deskripsi Video</h4>

                    <p id="main-video-desc" class="text-gray-700 text-justify leading-relaxed">
                        {{ $pinnedVideo->description }}
                    </p>
                </div>
            @else
                <div class="bg-gray-100 rounded-2xl aspect-video flex items-center justify-center">
                    <p class="text-gray-500 italic">Belum ada video yang disematkan.</p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-4">
            <div class="sticky top-6">
                <div
                    class="video-list-container max-h-[650px] overflow-y-auto pr-2 scrollbar scrollbar-thumb-[#001b6e] scrollbar-track-gray-200">
                    <div class="space-y-4">
                        @forelse($videos as $video)
                            <div class="video-item flex gap-4 cursor-pointer p-3 rounded-2xl hover:bg-gray-100 transition-all duration-300"
                                onclick="changeVideo(
            'https://www.youtube.com/embed/{{ $video->getYoutubeId() }}',
            {{ Js::from($video->title) }},
            {{ Js::from($video->description) }},
            '{{ \Carbon\Carbon::parse($video->published_at)->diffForHumans() }}'
        )">

                                <div class="relative w-32 aspect-video rounded-xl overflow-hidden shrink-0 shadow-sm">
                                    <img src="{{ $video->getThumbnail() }}" alt="{{ $video->title }}"
                                        class="w-full h-full object-cover">
                                    <div
                                        class="absolute inset-0 bg-black/20 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                                        <div
                                            class="w-8 h-8 bg-white/90 rounded-full flex items-center justify-center text-[#001b6e] text-xs">
                                            <i class="fas fa-play"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-[#001b6e] text-sm truncate mb-1"
                                        title="{{ $video->title }}">
                                        {{ $video->title }}
                                    </h4>
                                    <p class="text-gray-500 text-[11px] truncate" title="{{ $video->description }}">
                                        {{ $video->description }}
                                    </p>
                                    <div class="flex items-center text-gray-400 text-[10px] mt-1 font-medium">
                                        <span>
                                            <i class="fas fa-calendar-alt mr-1"></i>
                                            {{ \Carbon\Carbon::parse($video->published_at)->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-400 py-10 italic">Tidak ada video lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function changeVideo(url, title, desc, time) {
        const mainVideo = document.getElementById('main-video');
        const mainTitle = document.getElementById('main-video-title');
        const mainDesc = document.getElementById('main-video-desc');

        if (mainVideo) mainVideo.src = url;
        if (mainTitle) mainTitle.innerText = title;

        if (mainDesc) mainDesc.innerText = desc;

        if (window.innerWidth < 1024) {
            const playerContainer = document.querySelector('.video-player-container');
            if (playerContainer) {
                playerContainer.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        }
    }
</script>
