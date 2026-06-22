@extends('layout.style')

@section('content')
    <section class="py-8 md:py-20 min-h-fit">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 animate__animated animate__fadeIn">
                <h2 class="text-blue-600 font-bold tracking-[0.2em] uppercase text-xs mb-3">Publikasi</h2>
                <h1 class="text-3xl md:text-5xl font-black text-[#001b6e] mb-5 uppercase tracking-tight">Berita Balai</h1>
                <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($news as $item)
                    <div
                        class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 flex flex-col">

                        {{-- Image Area --}}
                        <div class="h-60 overflow-hidden relative bg-slate-200">
                       	    <img src="{{ asset('storage/' . $item->image) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="{{ $item->title }}" 
                                loading="lazy"
                                onerror="this.onerror=null; this.src='{{ asset('images/default-berita.jpg') }}';">

                            {{-- Badge Kategori --}}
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
                                    {{-- Gunakan created_at jika published_at kosong di DB --}}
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
                                <a href="{{ route('guest.beritabalai.show', $item->id) }}"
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
                    {{-- Tampilan saat data benar-benar tidak ada setelah di-filter --}}
                    <div
                        class="col-span-full text-center py-24 bg-white rounded-3xl border-2 border-dashed border-slate-200 shadow-inner">
                        <div class="bg-slate-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="newspaper" class="w-10 h-10 text-slate-300"></i>
                        </div>
                        <h3 class="text-slate-800 font-bold text-lg">Belum Ada Berita</h3>
                        <p class="text-slate-400 mt-1">Saat ini belum ada publikasi untuk kategori <strong>Balai
                                Berita</strong>.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($news->hasPages())
                <div class="mt-16 flex justify-center">
                    <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100">
                        {{ $news->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
