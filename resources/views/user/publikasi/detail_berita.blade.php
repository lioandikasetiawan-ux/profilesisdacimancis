@extends('layout.style')

@section('content')
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @php
                $kategoriCek = strtolower(trim($news->category));

                if ($kategoriCek == 'aboretum') {
                    $targetRoute = 'guest.arboretum';
                    $labelSemua = 'Lihat Semua Arboretum';
                } else {
                    $targetRoute = 'guest.beritabalai';
                    $labelSemua = 'Lihat Semua Berita';
                }
            @endphp

            <nav class="flex mb-10 text-xs md:text-sm items-center gap-3 animate__animated animate__fadeIn">
                <a href="{{ route('home') }}"
                    class="group flex items-center gap-2 text-gray-400 hover:text-[#001b6e] transition-all duration-300">
                    <div
                        class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center group-hover:bg-blue-50 group-hover:scale-110 transition-all">
                        <i data-lucide="home" class="w-4 h-4"></i>
                    </div>
                    <span class="font-medium">Beranda</span>
                </a>

                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-gray-300"></i>

                <a href="{{ route($targetRoute) }}"
                    class="hidden md:flex items-center gap-2 px-3 py-1 bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white transition-colors duration-300 rounded-full font-bold text-[10px] uppercase tracking-wider">
                    <i data-lucide="tag" class="w-3 h-3"></i>
                    {{ $news->category }}
                </a>

                <i class="hidden md:block fas fa-chevron-right text-[10px] text-gray-200"></i>

                <div class="flex items-center gap-2 flex-1 min-w-0">
                    <span
                        class="font-semibold text-gray-800 truncate bg-gradient-to-r from-gray-100 to-transparent px-3 py-1 rounded-r-lg border-l-4 border-blue-500 shadow-sm">
                        {{ Str::limit($news->title, 50) }}
                    </span>
                </div>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                {{-- KONTEN UTAMA --}}
                <main class="lg:col-span-8">
                    <article
                        class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="relative w-full h-[300px] md:h-[450px] overflow-hidden bg-gray-100">
                            <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}"
                                class="w-full h-full object-cover">
                        </div>

                        <div class="p-6 md:p-8">
                            <h1 class="text-2xl md:text-3xl font-bold text-[#001b6e] mb-4 leading-tight tracking-wide">
                                {{ $news->title }}
                            </h1>

                            <div class="flex flex-wrap gap-4 text-sm mb-6 pb-6 border-b border-gray-100 text-gray-500">
                                <span class="flex items-center gap-2"><i class="fas fa-calendar-alt text-gray-400"></i>
                                    {{ \Carbon\Carbon::parse($news->published_at)->translatedFormat('d F Y') }}</span>
                                <span class="flex items-center gap-2"><i class="fas fa-eye text-gray-400"></i>
                                    {{ number_format($news->views ?? 0) }} views</span>
                            </div>

                            <div class="prose prose-sm sm:prose max-w-none text-gray-600 leading-relaxed text-justify">
                                {!! $news->content !!}
                            </div>
                        </div>
                    </article>
                </main>

                {{-- SIDEBAR --}}
                <aside class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm sticky top-20">
                        <div class="px-5 py-4 bg-[#001b6e]">
                            <h3 class="font-medium text-white flex items-center">
                                {{-- Ikon diganti ke layer-group agar lebih umum --}}
                                <i class="fas fa-layer-group mr-2"></i>
                                {{-- Teks Otomatis Berubah Berdasarkan Kategori --}}
                                {{ $news->category === 'Aboretum' ? 'Arboretum Lainnya' : 'Berita Terkait' }}
                            </h3>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @php
                                // Query tetap memfilter kategori yang sama agar konten relevan
                                $otherNews = \App\Models\News::where('category', $news->category)
                                    ->where('id', '!=', $news->id)
                                    ->latest()
                                    ->take(5)
                                    ->get();
                            @endphp

                            @forelse ($otherNews as $item)
                                <a href="{{ route('guest.news.detail', $item->id) }}"
                                    class="p-4 hover:bg-gray-50 transition block group">
                                    <div class="flex gap-3">
                                        <div class="w-16 h-16 flex-shrink-0 bg-gray-100 rounded-md overflow-hidden">
                                            <img src="{{ asset('storage/' . $item->image) }}"
                                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4
                                                class="text-sm font-medium text-gray-700 line-clamp-2 mb-1 group-hover:text-[#001b6e]">
                                                {{ $item->title }}</h4>
                                            <span class="text-[10px] text-gray-400 uppercase">
                                                {{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="p-6 text-center text-gray-400 text-sm italic">Belum ada publikasi terkait.</p>
                            @endforelse
                        </div>

                        {{-- Footer Sidebar Dinamis (Tombol Lihat Semua) --}}
                        <div class="p-4 bg-gray-50 border-t border-gray-100 text-center">
                            <a href="{{ route($targetRoute) }}"
                                class="text-sm font-bold text-[#001b6e] hover:underline inline-flex items-center gap-1">
                                {{ $labelSemua }}
                                <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
