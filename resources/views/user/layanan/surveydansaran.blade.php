@extends('layout.style')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-4 relative">
                <span class="bg-clip-text text-[#001b6e]">
                    Survey Kepuasan Masyarakat
                </span>
            </h1>
            <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>
            <p class="text-slate-500 mt-2 pt-5">Indeks Kepuasan Masyarakat (IKM) BBWS Cimanuk Cisanggarung Tahun 2025</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-[2rem] shadow-xl border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="text-blue-600"></i> Statistik Kepuasan 2025
                    </h3>
                    <img src="{{ asset('images/SKM.png') }}" alt="Grafik SKM 2025" class="w-full h-auto rounded-xl">

                    <div class="mt-6 p-4 bg-blue-50 rounded-2xl border-l-4 border-blue-600">
                        <p class="text-sm text-slate-700 italic">
                            "Secara keseluruhan, SKM Tahun 2025 menunjukkan arah peningkatan, terutama pada paruh kedua
                            tahun..."
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-[#001b6e] p-8 rounded-[2rem] text-white text-center shadow-lg">
                    <p class="text-sm font-medium mb-4 uppercase tracking-widest opacity-80">Scan untuk mengisi survey</p>
                    <div class="bg-white p-4 rounded-2xl inline-block mb-4">
                        <img src="{{ asset('images/barcodeSKM.png') }}" alt="QR Survey" class="w-40 h-40">
                    </div>
                    <h4 class="font-bold text-lg leading-tight">SURVEY KEPUASAN MASYARAKAT</h4>
                    <p class="text-xs mt-2 opacity-70">Partisipasi Anda membantu kami meningkatkan layanan.</p>
                </div>

                <div class="bg-white p-6 rounded-[2rem] shadow-md border border-slate-50">
                    <h3 class="font-bold text-slate-800 mb-4 pb-2 border-b flex justify-between items-center">
                        Berita Lainnya
                    </h3>
                    <div class="space-y-4">
                        @forelse ($news->take(3) as $berita)
                            <a href="{{ route('guest.news.show', $berita->id) }}" class="flex gap-3 group cursor-pointer">
                                {{-- Thumbnail Berita --}}
                                <div
                                    class="w-20 h-16 bg-slate-200 rounded-lg overflow-hidden flex-shrink-0 shadow-sm border border-slate-100">
                                    <img src="{{ asset('storage/' . $berita->image) }}" alt="{{ $berita->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                </div>

                                <div class="flex-1 min-w-0">
                                    {{-- Judul Berita --}}
                                    <h4
                                        class="text-[11px] font-bold leading-tight text-slate-800 group-hover:text-blue-600 transition-colors line-clamp-2">
                                        {{ $berita->title }}
                                    </h4>
                                    {{-- Tanggal Berita --}}
                                    <div class="flex items-center gap-1 mt-1">
                                        <svg class="w-2.5 h-2.5 text-slate-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-[9px] text-slate-400 italic">
                                            {{ \Carbon\Carbon::parse($berita->created_at)->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4 italic">Belum ada berita tersedia.</p>
                        @endforelse
                    </div>

                    {{-- Tombol Selengkapnya --}}
                    @if ($news->count() > 0)
                        <div class="mt-6 pt-4 border-t border-slate-50">
                            <a href="{{ route('guest.news.show') }}"
                                class="flex items-center justify-center gap-2 text-[10px] font-bold uppercase tracking-wider text-blue-600 hover:text-blue-700 transition-colors group">
                                Berita Selengkapnya
                                <svg class="w-3 h-3 transform group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
