@extends('layout.style')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <!-- Hero Section dengan Pattern Elegan -->
        <div class="relative mb-12 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900/5 via-transparent to-yellow-600/5"></div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-yellow-500/10 rounded-full blur-3xl"></div>

            <div class="relative bg-white/80 backdrop-blur-sm rounded-3xl shadow-xl p-8 md:p-12 border border-white/20">
                <!-- Breadcrumb Elegan -->
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                    <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Beranda</a>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-gray-900 font-medium">Informasi Publik</span>
                </div>

                <!-- Header dengan Ornamen Elegan -->
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="relative">
                        <div
                            class="inline-flex items-center gap-2 bg-blue-50 px-4 py-2 rounded-full mb-4 border border-blue-100">
                            <span class="relative flex h-2 w-2">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                            </span>
                            <span class="text-xs font-semibold text-blue-700 tracking-wider uppercase">Layanan Informasi
                                Publik</span>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
                            Daftar Informasi<br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-yellow-600">
                                Publik BBWS Cimanuk
                            </span>
                        </h1>
                        <p class="text-lg text-gray-600 mt-4 max-w-2xl leading-relaxed">
                            Transparansi informasi untuk masyarakat menuju tata kelola pemerintahan yang baik dan bersih.
                        </p>
                    </div>

                    <!-- Quick Stats -->
                    <div class="flex gap-4 md:gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600">{{ $groupedRequests->count() }}</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider">Kategori</div>
                        </div>
                        <div class="w-px h-10 bg-gray-200"></div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-600">{{ $groupedRequests->flatten()->count() }}</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider">Total Item</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
            <!-- Main Content -->
            <main class="flex-1">
                <!-- Meta Info Premium -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Dikelola oleh</p>
                                    <p class="text-sm font-bold text-gray-900">PPID BBWS Cimanuk Cisanggarung</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-xl">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span class="text-sm font-medium text-gray-700">{{ date('d F Y') }}</span>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- LOOPING KATEGORI --}}
                @forelse ($groupedRequests as $category => $items)
                    <!-- Category Header Elegan -->
                    <div class="relative mb-8 group" id="category-{{ Str::slug($category) }}">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-2xl shadow-lg flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                    {{ $category }}
                                </h2>
                                <p class="text-sm text-gray-500 mt-1">{{ $items->count() }} dokumen tersedia</p>
                            </div>
                        </div>
                        <div
                            class="absolute -bottom-2 left-0 w-24 h-1 bg-gradient-to-r from-yellow-400 to-transparent rounded-full">
                        </div>
                    </div>

                    <!-- Items Grid -->
                    <div class="grid grid-cols-1 gap-4 mb-16">
                        @foreach ($items as $index => $item)
                            <div class="group relative bg-white rounded-2xl border-2 border-gray-100 hover:border-blue-200 shadow-sm hover:shadow-xl transition-all duration-500 overflow-hidden"
                                style="animation: slideInUp 0.6s ease-out {{ $index * 0.1 }}s both;">
                                <!-- Background Pattern -->
                                <div
                                    class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-blue-50 via-transparent to-yellow-50">
                                    </div>
                                    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>
                                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-yellow-500/5 rounded-full blur-3xl">
                                    </div>
                                </div>

                                <!-- Status Badge Absolute -->
                                <div class="absolute top-4 right-4 z-10">
                                    @if (($item->type === 'download' && $item->file_path) || ($item->type === 'link' && $item->related_link))
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-50 border border-green-200 rounded-full shadow-sm">
                                            <span class="relative flex h-2 w-2">
                                                <span
                                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                                            </span>
                                            <span class="text-xs font-semibold text-green-700">Tersedia</span>
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 border border-red-200 rounded-full">
                                            <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                                            <span class="text-xs font-semibold text-red-600">Belum Tersedia</span>
                                        </span>
                                    @endif
                                </div>

                                <div class="relative p-6">
                                    <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                                        <!-- Content Left -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-3 mb-3">

                                                <span class="text-xs text-gray-500">
                                                    <span class="font-medium text-gray-700">Diperbarui:</span>
                                                    {{ $item->updated_at->format('d M Y') }}
                                                </span>
                                            </div>
                                            <h3
                                                class="text-lg font-semibold text-gray-900 group-hover:text-blue-600 transition-colors leading-relaxed">
                                                {{ $item->title }}
                                            </h3>

                                        </div>

                                        <!-- Action Button -->
                                        <div class="flex-shrink-0">
                                            @if ($item->type === 'download' && $item->file_path)
                                                <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank"
                                                    class="relative inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-4 py-2 rounded-lg shadow-sm hover:shadow-md transition-all duration-300 group/btn overflow-hidden">
                                                    <span
                                                        class="absolute inset-0 bg-white opacity-0 group-hover/btn:opacity-10 transition-opacity"></span>
                                                    <svg class="w-4 h-4 group-hover/btn:animate-bounce" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4">
                                                        </path>
                                                    </svg>
                                                    <span class="text-xs font-bold uppercase tracking-tight">Unduh</span>
                                                </a>
                                            @elseif($item->type === 'link' && $item->related_link)
                                                <a href="{{ $item->related_link }}" target="_blank"
                                                    class="relative inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white px-4 py-2 rounded-lg shadow-sm hover:shadow-md transition-all duration-300 group/btn overflow-hidden">
                                                    <span
                                                        class="absolute inset-0 bg-white opacity-0 group-hover/btn:opacity-10 transition-opacity"></span>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                                        </path>
                                                    </svg>
                                                    <span
                                                        class="text-xs font-bold uppercase tracking-tight">Kunjungi</span>
                                                </a>
                                            @else
                                                <div
                                                    class="inline-flex items-center gap-2 bg-gray-50 text-gray-400 px-4 py-2 rounded-lg border border-gray-100">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                                                        </path>
                                                    </svg>
                                                    <span class="text-xs font-bold uppercase tracking-tight">Proses</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <!-- Empty State Elegan -->
                    <div class="relative bg-white rounded-3xl border-2 border-dashed border-gray-200 p-16 text-center">
                        <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
                        <div class="relative">
                            <div
                                class="w-32 h-32 mx-auto bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center mb-6">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Informasi Publik</h3>
                            <p class="text-gray-500 max-w-md mx-auto">
                                Tim PPID sedang mempersiapkan dokumen informasi publik. Silakan kunjungi kembali nanti.
                            </p>
                        </div>
                    </div>
                @endforelse

                <!-- Informasi Footer Premium -->
                <div class="mt-12 bg-gradient-to-br from-blue-900 to-indigo-900 rounded-3xl shadow-2xl overflow-hidden">
                    <div class="relative p-8 md:p-10">
                        <!-- Decorative Elements -->
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl"></div>
                        <div class="absolute bottom-0 left-0 w-64 h-64 bg-yellow-500/5 rounded-full blur-3xl"></div>

                        <div class="relative flex flex-col md:flex-row items-start gap-8">
                            <div class="flex-1">
                                <div class="inline-flex items-center gap-2 bg-white/10 px-4 py-2 rounded-full mb-4">
                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-xs font-semibold text-white uppercase tracking-wider">Informasi
                                        Penting</span>
                                </div>
                                <h4 class="text-2xl font-bold text-white mb-3">Butuh Bantuan Akses Informasi?</h4>
                                <p class="text-blue-100 leading-relaxed">
                                    Jika Anda mengalami kesulitan dalam mengakses dokumen informasi publik,
                                    silakan hubungi petugas PPID kami melalui kontak di bawah ini.
                                </p>
                                <div class="flex flex-wrap gap-4 mt-6">
                                    <div class="flex items-center gap-3 bg-white/10 px-4 py-2 rounded-xl">
                                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                            </path>
                                        </svg>
                                        <span class="text-white font-medium">(026) 1234-5678</span>
                                    </div>
                                    <div class="flex items-center gap-3 bg-white/10 px-4 py-2 rounded-xl">
                                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        <span class="text-white font-medium">ppid@bbwscimanuk.com</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <div
                                    class="w-32 h-32 bg-white/10 rounded-3xl flex items-center justify-center backdrop-blur">
                                    <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z">
                                        </path>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Sidebar Premium -->
            <aside class="lg:w-80 flex-shrink-0">
                <div class="top-6 space-y-6">
                    <!-- Quick Actions -->
                    {{-- <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-sm font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <span class="w-1 h-4 bg-blue-600 rounded-full"></span>
                            AKSI CEPAT
                        </h3>
                        <div class="space-y-3">
                            <button
                                class="w-full flex items-center gap-3 p-3 text-left bg-gray-50 hover:bg-blue-50 rounded-xl transition-colors group">
                                <div
                                    class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center group-hover:bg-blue-600 transition-colors">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-white" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 group-hover:text-blue-600">Cari Informasi
                                    </p>
                                    <p class="text-xs text-gray-500">Temukan dokumen yang Anda butuhkan</p>
                                </div>
                            </button>
                            <button
                                class="w-full flex items-center gap-3 p-3 text-left bg-gray-50 hover:bg-blue-50 rounded-xl transition-colors group">
                                <div
                                    class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center group-hover:bg-blue-600 transition-colors">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-white" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 group-hover:text-blue-600">Permohonan
                                        Informasi</p>
                                    <p class="text-xs text-gray-500">Ajukan permohonan dokumen</p>
                                </div>
                            </button>
                        </div>
                    </div> --}}

                    <!-- Berita Terbaru Card Premium -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 p-6">
                            <h3 class="text-white font-bold flex items-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z">
                                    </path>
                                </svg>
                                Berita & Pengumuman
                            </h3>
                            <p class="text-yellow-100 text-sm mt-1">Informasi terbaru dari BBWS Cimanuk</p>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @forelse($news->take(4) as $berita)
                                <a href="{{ route('guest.news.show', $berita->id) }}"
                                    class="block p-4 hover:bg-gray-50 transition-colors group">
                                    <div class="flex gap-3">
                                        <div
                                            class="w-16 h-16 bg-gray-100 rounded-xl overflow-hidden shadow-sm group-hover:shadow-md transition-all flex-shrink-0">
                                            <img src="{{ asset('storage/' . $berita->image) }}"
                                                alt="{{ $berita->title }}"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4
                                                class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-2">
                                                {{ $berita->title }}
                                            </h4>
                                            <div class="flex items-center gap-1 mt-2">
                                                <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <p class="text-xs text-gray-500">
                                                    {{ \Carbon\Carbon::parse($berita->created_at)->diffForHumans() }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="p-8 text-center">
                                    <p class="text-sm text-gray-400">Belum ada berita terbaru</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="p-4 border-t border-gray-100">
                            <a href="{{ route('guest.news.show') }}"
                                class="w-full flex items-center justify-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700 py-2 px-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all">
                                <span>Lihat Semua Berita</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Informasi Kontak -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-sm font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <span class="w-1 h-4 bg-yellow-400 rounded-full"></span>
                            KONTAK PPID
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Alamat</p>
                                    <p class="text-sm font-medium text-gray-900">Jl. A. Yani No. 283, Cirebon</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Email</p>
                                    <p class="text-sm font-medium text-gray-900">ppid@bbwscimanuk.com</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Telepon</p>
                                    <p class="text-sm font-medium text-gray-900">(026) 1234-5678</p>
                                </div>
                            </div>
                        </div>
                        <hr class="my-4 border-gray-100">
                        <div class="flex gap-2">
                            <span class="text-xs text-gray-500">Jam Kerja:</span>
                            <span class="text-xs font-medium text-gray-900">Senin - Jumat, 08:00 - 16:00</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <button id="backToTop" onclick="scrollToTop()"
        class="fixed bottom-8 right-8 z-50 p-3 bg-white text-blue-600 border border-slate-200 rounded-full shadow-lg opacity-0 translate-y-10 invisible transition-all duration-300 hover:bg-blue-600 hover:text-white group"
        aria-label="Back to Top">
        <svg class="w-5 h-5 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    <script>
        const backToTopButton = document.getElementById("backToTop");

        // Munculkan tombol saat scroll mencapai 300px
        window.onscroll = function() {
            if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                backToTopButton.classList.remove("opacity-0", "translate-y-10", "invisible");
                backToTopButton.classList.add("opacity-100", "translate-y-0", "visible");
            } else {
                backToTopButton.classList.add("opacity-0", "translate-y-10", "invisible");
                backToTopButton.classList.remove("opacity-100", "translate-y-0", "visible");
            }
        };

        // Fungsi scroll ke atas dengan efek halus
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>

    <!-- Custom Animations -->
    <style>
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bg-grid-pattern {
            background-image:
                linear-gradient(rgba(0, 0, 0, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 0, 0, 0.05) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: hidden;
            overflow: hidden;
        }
    </style>
@endsection
