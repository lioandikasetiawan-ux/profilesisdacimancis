<section id="about-us" class="relative py-16 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-[#EFB800]/55 via-[#FFD700]/45 to-[#FFED4E]/35"></div>

    <div class="absolute -top-24 -left-24 w-72 h-72 bg-white/25 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-20 -right-20 w-72 h-72 bg-white/15 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <div class="relative group">
                <div class="absolute -inset-3 bg-gradient-to-br from-[#001b6e] to-[#EFB800] rounded-2xl blur opacity-20 group-hover:opacity-30 transition duration-500"></div>

                @if($tentang && $tentang->image)
                    <img src="{{ asset('storage/' . $tentang->image) }}" alt="{{ $tentang->title }}"
                         class="relative w-full h-[360px] object-cover rounded-2xl shadow-xl">
                @else
                    {{-- Gambar Default jika database kosong --}}
                    <img src="{{ asset('images/tentang.jpg') }}" alt="Tentang BBWS Cimancis"
                         class="relative w-full h-[360px] object-cover rounded-2xl shadow-xl">
                @endif
            </div>

            <div>
                <span class="inline-flex items-center mb-4 px-4 py-1 text-sm font-semibold text-[#001b6e] bg-white/70 rounded-full shadow">
                    Tentang Kami
                </span>

                <h3 class="text-3xl md:text-4xl font-extrabold mb-5 leading-tight text-[#001b6e]">
                    {!! nl2br(e($tentang->title ?? 'BBWS Cimanuk-Cisanggarung')) !!}
                </h3>

                <div class="space-y-4 text-gray-800 leading-relaxed text-sm md:text-base text-justify hyphens-auto">
                    @if($tentang && $tentang->description)
                        {!! nl2br(e($tentang->description)) !!}
                    @else
                        <p>Data profil belum diisi di dashboard admin.</p>
                    @endif
                </div>

                <div class="mt-6">
                    <div class="w-16 h-1 bg-gradient-to-r from-[#001b6e] to-[#EFB800] rounded-full"></div>
                </div>
            </div>

        </div>
    </div>
</section>