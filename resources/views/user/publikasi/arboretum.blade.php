@extends('layout.style')

@section('content')
    <section class="py-8 md:py-20 min-h-fit">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 animate__animated animate__fadeIn">
                <h2 class="text-blue-600 font-bold tracking-[0.2em] uppercase text-xs mb-3">Publikasi</h2>
                <h1 class="text-3xl md:text-5xl font-black text-[#001b6e] mb-5 uppercase tracking-tight">Arboretum</h1>
                <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div
                class="max-w-7xl mx-auto rounded-3xl overflow-hidden h-[350px] md:h-[450px] relative shadow-2xl shadow-blue-100 group">
                <img src="{{ asset('images/banner-beritaaboretum.png') }}" alt="banner-aboretum"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">

                <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-black/40 to-black/70"></div>

                <div
                    class="absolute inset-0 flex flex-col items-center justify-center text-center p-6 animate__animated animate__fadeInUp">
                    <div class="flex items-center gap-2 mb-4">
                        <span
                            class="px-4 py-1.5 bg-green-500/20 border border-yellow-400 text-yellow-300 text-[10px] font-bold rounded-full uppercase tracking-widest backdrop-blur-sm">
                            <i class="fas fa-tree mr-1"></i> Konservasi
                        </span>

                        <span
                            class="px-4 py-1.5 bg-white/10 text-white text-[10px] font-bold rounded-full uppercase tracking-widest backdrop-blur-sm">
                            BBWS Cimanuk Cisanggarung
                        </span>
                    </div>

                    <h1
                        class="text-3xl md:text-5xl font-extrabold text-white leading-tight tracking-tight max-w-3xl drop-shadow-lg">
                        Pusat Publikasi & Berita Digital <span class="text-yellow-400">Arboretum</span>
                    </h1>

                    <p class="mt-4 text-sm md:text-base text-gray-200 max-w-xl leading-relaxed drop-shadow">
                        Kumpulan artikel, studi konservasi, dan laporan kegiatan terbaru dari laboratorium alam hulu DAS
                        Cimanuk.
                    </p>
                </div>
            </div>
            <div class="mt-8">

                <details
                    class="group bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden transition-all duration-300">

                    <summary
                        class="flex items-center justify-between p-5 cursor-pointer list-none hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-[#001b6e]">
                                <i class="fas fa-file-pdf text-lg"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-[#001b6e]">Dokumen Profil Arboretum</h3>
                                <p class="text-xs text-gray-500">Klik untuk melihat detail dokumen PDF</p>
                            </div>
                        </div>

                        <div class="text-gray-400 group-open:rotate-180 transition-transform duration-300">
                            <i data-lucide="chevron-down" class="w-5 h-5"></i>
                        </div>
                    </summary>

                    <div class="p-5 pt-0 border-t border-gray-100 animate__animated animate__fadeIn">
                        <div
                            class="relative w-full aspect-[4/3] md:aspect-video rounded-lg overflow-hidden border border-gray-200 mt-4 bg-gray-50">
                            <iframe src="https://drive.google.com/file/d/1wYMq0Ojwq7Q8Rn3o-OmMHRx_GpdJEP0c/preview"
                                class="absolute inset-0 w-full h-full" allow="autoplay" allowfullscreen>
                            </iframe>
                        </div>

                        <div class="flex justify-end gap-3 mt-4">
                            <a href="https://drive.google.com/file/d/1wYMq0Ojwq7Q8Rn3o-OmMHRx_GpdJEP0c/view?usp=sharing"
                                target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-[#001b6e] text-white text-xs font-bold rounded-lg hover:bg-blue-800 transition-all shadow-sm">
                                <i class="fas fa-external-link-alt"></i>
                                Buka di Tab Baru
                            </a>
                        </div>
                    </div>
                </details>
            </div>

            <div class="mt-12 mb-6 animate__animated animate__fadeIn">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-gray-100 pb-6">

                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-600/60">Koleksi
                                Digital</span>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">
                            Arsip <span class="text-[#001b6e]">Arboretum</span>
                        </h2>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex -space-x-2">
                            <div
                                class="w-8 h-8 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-file-alt text-[10px] text-gray-400"></i>
                            </div>
                            <div
                                class="w-8 h-8 rounded-full border-2 border-white bg-blue-50 flex items-center justify-center">
                                <i class="fas fa-search text-[10px] text-blue-400"></i>
                            </div>
                        </div>

                        <div class="h-8 w-[1px] bg-gray-200 mx-1 hidden md:block"></div>

                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold text-gray-400 uppercase leading-none">Total Materi</span>
                            <span class="text-xl font-black text-[#001b6e] leading-none mt-1">
                                {{ sprintf('%02d', $aboretum->total()) }} <span
                                    class="text-xs font-medium text-gray-400 ml-1">Publikasi</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 pt-5 animate__animated animate__fadeIn">
                @forelse($aboretum  as $item)
                    <div
                        class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 flex flex-col">

                        <div class="h-60 overflow-hidden relative bg-slate-200">
                            <img src="{{ asset('storage/' . $item->image) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="{{ $item->title }}">

                            <div class="absolute top-4 left-4">
                                <span
                                    class="bg-blue-600 text-white text-[10px] font-bold px-4 py-1.5 rounded-full uppercase tracking-wider shadow-lg">
                                    {{ $item->category }}
                                </span>
                            </div>
                        </div>

                        <div class="p-8 flex flex-col flex-grow">
                            <div class="flex items-center gap-2 mb-4">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                                <span class="text-slate-400 text-xs font-medium">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                                </span>
                            </div>

                            <h3
                                class="text-xl font-bold text-slate-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors duration-300">
                                {{ $item->title }}
                            </h3>

                            <p class="text-slate-500 text-sm leading-relaxed mb-6 line-clamp-3">
                                {{ strip_tags($item->content) }}
                            </p>

                            <div class="mt-auto pt-6 border-t border-slate-50">
                                <a href="{{ route('guest.arboretum.show', $item->id) }}"
                                    class="group/btn inline-flex items-center gap-2 text-blue-600 font-bold text-sm transition-all">
                                    Baca Selengkapnya
                                    <span class="group-hover/btn:translate-x-2 transition-transform duration-300">
                                        <i data-lucide="move-right" class="w-4 h-4"></i>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full text-center py-24 bg-white rounded-3xl border-2 border-dashed border-slate-200 shadow-inner">
                        <div class="bg-slate-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="newspaper" class="w-10 h-10 text-slate-300"></i>
                        </div>
                        <h3 class="text-slate-800 font-bold text-lg">Belum Ada Arboretum</h3>
                        <p class="text-slate-400 mt-1">Saat ini belum ada publikasi untuk kategori
                            <strong>Arboretum</strong>.
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($aboretum->hasPages())
                <div class="mt-16 flex justify-center">
                    <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100">
                        {{ $aboretum->links() }}
                    </div>
                </div>
            @endif
        </div>

    </section>
@endsection
