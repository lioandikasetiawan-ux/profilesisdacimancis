@extends('admin.dashboard.main')
@section('title', 'Kelola Video')
@section('content')

    <div class="pl-10 mt-5 items-center max-w-7xl mx-auto">
        <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div class="flex items-center justify-between col-span-3">
                    <h1 class="text-2xl font-bold leading-tight text-gray-900 dark:text-white">Kelola Galeri Video</h1>
                    <div class="flex">
                        <div class="relative w-full md:w-64 mr-3">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <form action="" method="GET" class="relative w-full md:w-64 mr-3">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    class="block w-full p-2.5 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Cari & Enter...">
                            </form>
                        </div>
                        <button onclick="openModal()"
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                            + Tambah Video
                        </button>
                    </div>
                </div>
            </div>


            {{-- Notifikasi Sukses --}}
            @if (session('success'))
                <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200"
                    role="alert">
                    <span class="font-medium">Sukses!</span> {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="py-3 px-6">No</th>
                            <th scope="col" class="py-3 px-6 text-center">Pin</th>
                            <th scope="col" class="py-3 px-6">Judul</th>
                            <th scope="col" class="py-3 px-6">Link YouTube</th>
                            <th scope="col" class="py-3 px-6 text-center">Status</th>
                            <th scope="col" class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($videos as $video)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50">
                                <td class="py-4 px-6">
                                    {{ ($videos->currentPage() - 1) * $videos->perPage() + $loop->iteration }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if ($video->is_pinned)
                                        <span
                                            class="inline-flex items-center justify-center p-1 text-blue-600 bg-blue-100 rounded-full"
                                            title="Video Utama">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path>
                                            </svg>
                                        </span>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $video->title }}</div>
                                    <div class="text-[10px] text-gray-400 italic">{{ Str::limit($video->description, 40) }}
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="{{ $video->youtube_link }}" target="_blank"
                                        class="text-blue-600 hover:underline flex items-center gap-1 text-xs">
                                        Lihat URL <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span
                                        class="{{ $video->status == 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }} text-[10px] font-bold px-2 py-0.5 rounded">
                                        {{ strtoupper($video->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-3">
                                        <button onclick="openEditModal({{ json_encode($video) }})"
                                            class="text-blue-600 hover:underline font-medium text-sm">Edit</button>
                                        <form action="{{ route('admin.publication.video.destroy', $video->id) }}"
                                            method="POST" onsubmit="return confirm('Hapus video ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:underline font-medium text-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-gray-400 italic">Belum ada data video.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH VIDEO --}}
    <div id="popup-tambah-video"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden flex items-center justify-center z-50 transition-all duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <div
                class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 rounded-t-2xl flex items-center justify-between text-white">
                <h2 class="text-2xl font-bold tracking-tight">Tambah Video Baru</h2>
                <button onclick="closeModal()" class="text-white/80 hover:text-white text-2xl">&times;</button>
            </div>

            <div class="p-6 bg-gray-50">
                <form action="{{ route('admin.publication.storevideo') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="author" value="{{ Auth::user()->name }}">

                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Judul Video <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="title" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Link YouTube <span
                                    class="text-red-500">*</span></label>
                            <input type="url" name="youtube_link"
                                placeholder="Contoh: https://www.youtube.com/watch?v=..." required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Deskripsi Singkat</label>
                            <textarea name="description" rows="3" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none resize-none"></textarea>
                        </div>

                        <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-xl">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="is_pinned" value="1"
                                    class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                                <div class="ml-3">
                                    <span class="block text-sm font-bold text-yellow-800">Pin Video (Utama)</span>
                                    <span class="block text-[11px] text-yellow-600">Video akan muncul di posisi paling
                                        besar
                                        di halaman publik.</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t">
                        <div class="flex gap-4">
                            <label class="inline-flex items-center"><input type="radio" name="status"
                                    value="published" checked><span class="ml-2 text-sm">Publish</span></label>
                            <label class="inline-flex items-center"><input type="radio" name="status"
                                    value="draft"><span class="ml-2 text-sm">Draft</span></label>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeModal()"
                                class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium">Batal</button>
                            <button type="submit"
                                class="px-8 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium shadow-lg hover:bg-blue-700">Simpan
                                Video</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT VIDEO --}}
    <div id="edit-video"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden flex items-center justify-center z-50 transition-all duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <div
                class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5 rounded-t-2xl flex items-center justify-between text-white">
                <h2 class="text-2xl font-bold tracking-tight text-white">Edit Detail Video</h2>
                <button onclick="closeModal()" class="text-white text-2xl">&times;</button>
            </div>

            <div class="p-6 bg-gray-50">
                <form id="form-edit-video" action="" method="POST" class="space-y-5">
                    @csrf @method('PUT')

                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Judul Video</label>
                        <input type="text" id="edit-video-title" name="title" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Link YouTube</label>
                        <input type="url" id="edit-video-link" name="youtube_link" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Deskripsi</label>
                        <textarea id="edit-video-description" name="description" rows="3" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 resize-none focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" id="edit-video-pin" name="is_pinned" value="1"
                                class="w-5 h-5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                            <div class="ml-3">
                                <span class="block text-sm font-bold text-blue-800">Sematkan sebagai Video Utama?</span>
                                <span class="block text-[11px] text-blue-600">Menyematkan video ini akan melepas status
                                    'Pin' pada video lainnya.</span>
                            </div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t">
                        <div class="flex gap-4">
                            <label class="inline-flex items-center cursor-pointer"><input type="radio"
                                    id="edit-video-pub" name="status" value="published" class="text-indigo-600"><span
                                    class="ml-2 text-sm">Publish</span></label>
                            <label class="inline-flex items-center cursor-pointer"><input type="radio"
                                    id="edit-video-draft" name="status" value="draft" class="text-indigo-600"><span
                                    class="ml-2 text-sm">Draft</span></label>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeModal()"
                                class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium">Batal</button>
                            <button type="submit"
                                class="px-8 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-medium shadow-lg hover:bg-indigo-700">Update
                                Video</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-4 px-10 pb-10">
        @if ($videos->hasPages())
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                {{ $videos->links() }}
            </div>
        @endif
    </div>

    <script>
        function openModal() {
            document.getElementById('popup-tambah-video').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('popup-tambah-video').classList.add('hidden');
            document.getElementById('edit-video').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function openEditModal(video) {
            document.getElementById('edit-video-title').value = video.title;
            document.getElementById('edit-video-description').value = video.description;
            document.getElementById('edit-video-link').value = video.youtube_link;

            // Handle Pin Checkbox
            document.getElementById('edit-video-pin').checked = video.is_pinned == 1;

            // Handle Status Radio
            if (video.status === 'published') {
                document.getElementById('edit-video-pub').checked = true;
            } else {
                document.getElementById('edit-video-draft').checked = true;
            }

            const formEdit = document.getElementById('form-edit-video');
            formEdit.action = `/admin/publikasi/addvideo/${video.id}`;

            document.getElementById('edit-video').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        window.onclick = function(event) {
            if (event.target.id == 'popup-tambah-video' || event.target.id == 'edit-video') closeModal();
        }
    </script>

@endsection
