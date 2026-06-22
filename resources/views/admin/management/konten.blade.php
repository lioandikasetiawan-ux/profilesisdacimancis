@extends('admin.dashboard.main')


@section('content')
    <div class="px-6 py-8 max-w-7xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Landing Page</h1>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Kolom Kiri (2/3) -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Banner Hero Section -->
                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <i data-lucide="images" class="w-5 h-5 text-blue-600"></i>
                            <h2 class="font-semibold text-gray-800">Banner Hero</h2>
                        </div>
                        <span
                            class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-medium">{{ $banners->count() }}
                            Banner</span>
                    </div>

                    <div class="p-6">
                        <!-- Form Upload Banner -->
                        <form action="{{ route('admin.banner.store') }}" method="POST" enctype="multipart/form-data"
                            class="mb-8 p-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200">
                            @csrf
                            <h3 class="text-sm font-semibold text-blue-800 mb-4 flex items-center gap-2">
                                <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                                Upload Banner Baru
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Judul Banner</label>
                                    <input type="text" name="title" placeholder="Contoh: Promo Spesial"
                                        class="w-full text-sm border-gray-200 rounded-lg px-4 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Pilih Gambar</label>
                                    <input type="file" name="banners[]" multiple
                                        class="w-full text-sm border-gray-200 rounded-lg px-4 py-2 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-600 mb-1">Deskripsi (Opsional)</label>
                                <textarea name="description" placeholder="Tulis deskripsi banner..."
                                    class="w-full text-sm border-gray-200 rounded-lg px-4 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                                    rows="2"></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-3 rounded-lg transition-all flex items-center justify-center gap-2">
                                <i data-lucide="upload" class="w-4 h-4"></i>
                                UPLOAD BANNER BARU
                            </button>
                        </form>

                        <!-- Daftar Banner -->
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Daftar Banner Aktif</h3>
                        <div class="grid grid-cols-2 gap-4">
                            @forelse($banners as $banner)
                                <div
                                    class="relative group rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-all">
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . $banner->image) }}"
                                            class="w-full h-36 object-cover group-hover:scale-105 transition-transform duration-300">
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-white border-t border-gray-100">
                                        <p class="text-xs font-semibold text-gray-800 truncate">{{ $banner->title }}</p>
                                        @if ($banner->description)
                                            <p class="text-[10px] text-gray-500 truncate mt-1">{{ $banner->description }}
                                            </p>
                                        @endif
                                    </div>
                                    <div
                                        class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <form action="{{ route('admin.banner.destroy', $banner->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="p-2 bg-red-500 hover:bg-red-600 text-white rounded-lg shadow-lg transition-all"
                                                onclick="return confirm('Hapus banner ini?')">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div
                                    class="col-span-2 py-12 text-center border-2 border-dashed border-gray-200 rounded-2xl">
                                    <i data-lucide="image" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
                                    <p class="text-gray-400 text-sm">Belum ada banner</p>
                                    <p class="text-gray-300 text-xs mt-1">Upload banner pertama Anda</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Tentang Perusahaan Section -->
                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center gap-2">
                            <i data-lucide="building-2" class="w-5 h-5 text-blue-600"></i>
                            <h2 class="font-semibold text-gray-800">Tentang Perusahaan</h2>
                        </div>
                    </div>

                    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data"
                        class="p-6">
                        @csrf @method('PUT')
                        <div class="grid md:grid-cols-5 gap-6">
                            <!-- Kolom Foto -->
                            <div class="md:col-span-2">
                                <div class="bg-gray-50 rounded-xl p-4 border-2 border-dashed border-gray-200">
                                    <img id="aboutPreview"
                                        src="{{ $tentang && $tentang->image ? asset('storage/' . $tentang->image) : 'https://via.placeholder.com/300x200?text=Preview+Image' }}"
                                        class="w-full h-44 object-cover rounded-lg mb-3 border-2 border-white shadow-sm">
                                    <label
                                        class="cursor-pointer bg-gray-100 hover:bg-gray-200 text-xs font-semibold px-4 py-2.5 rounded-lg w-full inline-block text-center transition-all">
                                        <i data-lucide="camera" class="w-4 h-4 inline mr-1"></i>
                                        GANTI FOTO
                                        <input type="file" name="image" class="hidden"
                                            onchange="previewImg(this, 'aboutPreview')">
                                    </label>
                                    <p class="text-[10px] text-gray-400 text-center mt-2">Format: JPG, PNG. Maks: 2MB</p>
                                </div>
                            </div>

                            <!-- Kolom Form -->
                            <div class="md:col-span-3 space-y-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Judul Utama</label>
                                    <input type="text" name="title"
                                        value="{{ $tentang->title ?? 'Tentang Perusahaan Kami' }}"
                                        class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                                        placeholder="Masukkan judul...">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Deskripsi</label>
                                    <textarea name="description" rows="5"
                                        class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                                        placeholder="Tulis deskripsi perusahaan...">{{ $tentang->description ?? '' }}</textarea>
                                </div>
                                <button type="submit"
                                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3.5 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                    <i data-lucide="save" class="w-4 h-4"></i>
                                    SIMPAN PERUBAHAN
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Kolom Kanan (1/3) - Social Media -->
            <div
                class="bg-white max-h-[400px] overflow-y-auto rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full">
                <div class="px-6 py-5 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-blue-600 rounded-lg shadow-lg shadow-blue-200">
                            <i data-lucide="share-2" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-gray-800 text-sm">Social Media</h2>
                            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">Official Links</p>
                        </div>
                    </div>
                    <button onclick="toggleSocModal(true)"
                        class="w-8 h-8 flex items-center justify-center bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white rounded-lg transition-all active:scale-90">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    @forelse ($socials as $social)
                        @php
                            $platforms = [
                                'instagram' => [
                                    'icon' => 'instagram',
                                    'color' => 'from-pink-500 via-red-500 to-yellow-500',
                                ],
                                'facebook' => ['icon' => 'facebook', 'color' => 'from-blue-600 to-blue-700'],
                                'youtube' => ['icon' => 'youtube', 'color' => 'from-red-600 to-red-700'],
                                'twitter' => ['icon' => 'twitter', 'color' => 'from-gray-800 to-black'],
                                'x' => ['icon' => 'twitter', 'color' => 'from-gray-900 to-black'],
                                'tiktok' => ['icon' => 'music-2', 'color' => 'from-black to-slate-800'],
                            ];
                            $current = $platforms[strtolower($social->platform)] ?? [
                                'icon' => 'share-2',
                                'color' => 'from-gray-400 to-gray-600',
                            ];
                        @endphp

                        <div
                            class="flex items-center justify-between p-3 border border-gray-50 rounded-2xl bg-white shadow-sm hover:border-blue-100 transition-all group">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="shrink-0 w-11 h-11 bg-gradient-to-br {{ $current['color'] }} rounded-xl flex items-center justify-center text-white shadow-sm">
                                    <i data-lucide="{{ $current['icon'] }}" class="w-5 h-5"></i>
                                </div>

                                <div class="min-w-0">
                                    <h4 class="text-xs font-black text-gray-800 truncate">
                                        {{ $social->platform == 'x' ? 'X (Twitter)' : ucfirst($social->platform) }}
                                    </h4>
                                    <p class="text-[10px] text-gray-400 truncate w-32 md:w-40">
                                        {{ $social->url }}
                                    </p>
                                </div>
                            </div>

                            <form action="{{ route('admin.social.destroy', $social->id) }}" method="POST"
                                class="shrink-0 ml-2">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="p-2 text-gray-300 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    onclick="return confirm('Hapus link ini?')">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <i data-lucide="info" class="w-8 h-8 text-gray-200 mx-auto mb-2"></i>
                            <p class="text-xs text-gray-400 font-medium">Belum ada link</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>


    <!-- Modal Social Media -->
    <div id="socModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md transform transition-all scale-95 opacity-0 animate-in fade-in zoom-in duration-200"
            id="modalContent">
            <div class="p-6 border-b border-gray-100">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Tambah Akun Baru</h3>
                        <p class="text-xs text-gray-400 mt-1">Hubungkan social media perusahaan Anda</p>
                    </div>
                    <button onclick="toggleSocModal(false)" class="p-2 hover:bg-gray-100 rounded-lg transition-all">
                        <i data-lucide="x" class="w-5 h-5 text-gray-400"></i>
                    </button>
                </div>
            </div>

            <form action="{{ route('socials.store') }}" method="POST" class="p-6 space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Pilih
                        Platform</label>
                    <select name="platform"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all appearance-none bg-white shadow-sm cursor-pointer">
                        <option value="instagram" class="py-2">?? Instagram</option>
                        <option value="facebook" class="py-2">?? Facebook</option>
                        <option value="youtube" class="py-2">?? YouTube</option>
                        <option value="tiktok" class="py-2">?? TikTok</option>
                        <option value="x" class="py-2">?? X (Twitter)</option>
                        <option value="linkedin" class="py-2">?? LinkedIn</option>
                        <option value="website" class="py-2">?? Website Official</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">URL
                        Profil</label>
                    <input type="url" name="url" placeholder="https://instagram.com/username" required
                        class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
                </div>

                <div class="flex items-center gap-3 py-2">
                    <input type="checkbox" name="is_active" value="1" checked
                        class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-gray-300">
                    <label class="text-sm font-medium text-gray-600">Aktifkan dan tampilkan di website</label>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-4 rounded-xl transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    TAMBAHKAN AKUN
                </button>
            </form>
        </div>
    </div>
    <div
        class="bg-white ml-8 rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow mt-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <i data-lucide="shield-check" class="w-5 h-5 text-red-600"></i>
                <h2 class="font-semibold text-gray-800">Foto highlight (Pop-up)</h2>
            </div>
            <span
                class="text-[10px] bg-red-100 text-red-700 px-3 py-1 rounded-full font-bold uppercase tracking-wider">Penting</span>
        </div>

        <form action="{{ route('gratifikasi.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf @method('PUT')
            <div class="grid md:grid-cols-5 gap-6">
                <div class="md:col-span-2">
                    <div class="bg-red-50 rounded-xl p-4 border-2 border-dashed border-red-200">
                        <img id="gratifikasiPreview"
                            src="{{ $gratifikasi && $gratifikasi->image ? asset('storage/' . $gratifikasi->image) : 'https://via.placeholder.com/400x400?text=Anti+Gratifikasi' }}"
                            class="w-full h-56 object-contain rounded-lg mb-3 shadow-sm bg-white">

                        <label
                            class="cursor-pointer bg-white hover:bg-gray-50 text-red-600 border border-red-200 text-xs font-bold px-4 py-3 rounded-lg w-full inline-block text-center transition-all shadow-sm">
                            <i data-lucide="image-plus" class="w-4 h-4 inline mr-1"></i>
                            PILIH FOTO POP-UP
                            <input type="file" name="image" class="hidden"
                                onchange="previewImg(this, 'gratifikasiPreview')">
                        </label>
                    </div>
                </div>

                <div class="md:col-span-3 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="p-4 bg-amber-50 border border-amber-100 rounded-xl">
                            <h4 class="text-sm font-bold text-amber-800 flex items-center gap-2 mb-2">
                                <i data-lucide="info" class="w-4 h-4"></i>
                                Panduan Gambar
                            </h4>
                            <ul class="text-xs text-amber-700 space-y-1.5 list-disc ml-4">
                                <li>Gunakan gambar dengan aspek rasio <b>1:1 (Kotak)</b> agar pas di pop-up.</li>
                                <li>Pastikan teks di dalam gambar terbaca jelas.</li>
                                <li>Ukuran file maksimal <b>2MB</b> (Format: JPG, PNG).</li>
                            </ul>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Status Pop-up</label>
                            <select name="is_active"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                                <option value="1" {{ ($gratifikasi->is_active ?? 1) == 1 ? 'selected' : '' }}>
                                    Aktifkan (Muncul saat web dibuka)</option>
                                <option value="0" {{ ($gratifikasi->is_active ?? 0) == 0 ? 'selected' : '' }}>
                                    Nonaktifkan</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit"
                        class="mt-6 w-full bg-slate-800 hover:bg-slate-900 text-white font-semibold py-4 rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        UPDATE FOTO GRATIFIKASI
                    </button>
                </div>
            </div>
        </form>
    </div>
    @push('scripts')
<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>
        <script>
            function previewImg(input, targetId) {
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        document.getElementById(targetId).src = e.target.result;
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }

            function toggleSocModal(show) {
                const modal = document.getElementById('socModal');
                if (show) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    if (window.refreshIcons) window.refreshIcons();
                } else {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            }
            window.addEventListener('load', () => {
                if (window.refreshIcons) {
                    window.refreshIcons();
                }
            });
        </script>
    @endpush

    <style>
        .animate-in {
            animation-duration: 0.2s;
            animation-fill-mode: both;
        }

        .fade-in {
            animation-name: fadeIn;
        }

        .zoom-in {
            animation-name: zoomIn;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.95);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .overflow-y-auto::-webkit-scrollbar {
            width: 4px;
        }

        .overflow-y-auto::-webkit-scrollbar-track {
            background: transparent;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
    </style>
@endsection
