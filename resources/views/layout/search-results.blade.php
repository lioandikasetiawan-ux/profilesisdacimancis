@extends('layout.style')

@section('content')
    <div class="bg-slate-50 min-h-screen py-12">
        <div class="max-w-4xl mx-auto px-4">

            {{-- Header --}}
            <div class="mb-10 bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                <h1 class="text-3xl font-black text-slate-900 leading-tight">Hasil Pencarian</h1>
                <p class="text-slate-500 mt-2">
                    Menampilkan hasil untuk kata kunci:
                    <span class="font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full ml-1">"{{ $query }}"</span>
                </p>
                <div class="mt-4 flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest">
                    <i class="fas fa-info-circle text-blue-500"></i>
                    Ditemukan {{ $results->count() }} item yang relevan
                </div>
            </div>

            {{-- List --}}
            <div class="space-y-4">
                @forelse($results as $result)
                    <div
                        class="group bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 hover:border-blue-400 hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-300">
                        <div class="flex items-center justify-between mb-4">
                            {{-- Badge Dinamis --}}
                            <span
                                class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border
                            {{ $result['type'] == 'Berita'
                                ? 'bg-green-50 text-green-700 border-green-100'
                                : ($result['type'] == 'Fitur & SOP'
                                    ? 'bg-indigo-50 text-indigo-700 border-indigo-100'
                                    : ($result['type'] == 'Video'
                                        ? 'bg-red-50 text-red-700 border-red-100'
                                        : 'bg-blue-50 text-blue-700 border-blue-100')) }}">
                                {{ $result['type'] }}
                            </span>
                            <i class="fas fa-chevron-right text-slate-200 group-hover:text-blue-500 transition-colors"></i>
                        </div>

                        <h3
                            class="text-xl font-extrabold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors leading-snug">
                            <a href="{{ $result['url'] }}">
                                {{ $result['title'] }}
                            </a>
                        </h3>

                        <p class="text-slate-500 text-sm leading-relaxed mb-6 line-clamp-2 italic">
                            {{ $result['desc'] }}
                        </p>

                        <div class="pt-4 border-t border-slate-50">
                            <a href="{{ $result['url'] }}"
                                class="text-blue-600 font-bold text-sm flex items-center gap-2 group-hover:gap-4 transition-all">
                                <span>Buka Selengkapnya</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div
                        class="text-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-slate-200 shadow-inner">
                        <div class="text-6xl mb-4 animate-bounce">🔍</div>
                        <h3 class="text-2xl font-black text-slate-800 mb-2">Tidak ada hasil ditemukan</h3>
                        <p class="text-slate-400 text-sm max-w-xs mx-auto mb-8">
                            Kami tidak dapat menemukan apapun untuk kata kunci <span
                                class="font-bold text-slate-600">"{{ $query }}"</span>.
                        </p>
                        <a href="{{ url('/') }}"
                            class="inline-flex items-center gap-2 bg-slate-900 text-white px-8 py-3 rounded-full font-bold hover:bg-blue-600 transition-all shadow-lg">
                            <i class="fas fa-home"></i> Kembali ke Beranda
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <script>
	
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil ID dari URL Hash (contoh: #pengaduan)
            const hash = window.location.hash.substring(1);

            if (hash) {
                // Panggil fungsi switchTab yang sudah Anda buat di file tersebut
                switchTab(hash);

                // Scroll ke posisi tab agar terlihat oleh user
                const element = document.getElementById(hash);
                if (element) {
                    element.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    </script>
@endsection
