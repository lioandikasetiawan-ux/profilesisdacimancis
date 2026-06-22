@extends('admin.dashboard.main')
@section('title', 'Kelola Foto')
@section('content')
    <div class="pl-10 mt-5 items-center max-w-7xl mx-auto">
        <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
            <div class="grid grid-cols-3 gap-4 mb-4">
                <div class="flex items-center justify-between col-span-3">
                    <h1 class="text-2xl font-bold leading-tight text-gray-900 dark:text-white">
                        Kelola Galeri Foto
                    </h1>

                    <div class="flex items-center gap-3">
                        <form action="{{ route('admin.publication.addpicture') }}" method="GET"
                            class="relative w-full md:w-64">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="block w-full p-2.5 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Cari & Enter...">
                        </form>

                        <button onclick="openModal()"
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                            + Tambah Gambar
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="py-3 px-6">No</th>
                            <th scope="col" class="py-3 px-6 text-center">Pin</th>
                            <th scope="col" class="py-3 px-6">Gambar</th>
                            <th scope="col" class="py-3 px-6">Judul</th>
                            <th scope="col" class="py-3 px-6">Kategori</th>
                            <th scope="col" class="py-3 px-6">Author</th>
                            <th scope="col" class="py-3 px-6 text-center">Status</th>
                            <th scope="col" class="py-3 px-6">Tanggal</th>
                            <th scope="col" class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($galleries as $gallery)
                            <tr
                                class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="py-4 px-6">
                                    {{ ($galleries->currentPage() - 1) * $galleries->perPage() + $loop->iteration }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if ($gallery->is_pinned)
                                        <span
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-yellow-50 text-yellow-600 border border-yellow-200 shadow-sm"
                                            title="Tersemat">

                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path>
                                            </svg>

                                        </span>
                                    @else
                                        <span class="text-gray-400 font-medium">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <img src="{{ asset('storage/' . $gallery->image) }}"
                                        class="w-20 h-12 object-cover rounded shadow-sm">
                                </td>
                                <td class="py-4 px-6 font-medium text-gray-900 dark:text-white">{{ $gallery->title }}</td>
                                <td class="py-4 px-6">{{ $gallery->category }}</td>
                                <td class="py-4 px-6">{{ $gallery->author }}</td>
                                <td class="py-4 px-6 text-center text-xs">
                                    <span
                                        class="px-2 py-1 rounded-full {{ $gallery->status == 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                                        {{ ucfirst($gallery->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">{{ \Carbon\Carbon::parse($gallery->published_at)->format('d/m/Y') }}
                                </td>
                                <td class="py-4 px-6 flex items-center justify-center gap-3 mt-2">
                                    <button
                                        onclick="openEditModal({{ json_encode($gallery) }}, '{{ route('admin.gallery.update', $gallery->id) }}')"
                                        class="text-blue-600 dark:text-blue-500 font-bold hover:underline">Edit</button>

                                    <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus foto ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 dark:text-red-500 font-bold hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-10 text-center text-gray-400 italic">Belum ada foto dalam
                                    galeri.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH --}}
    <div id="popup-tambah-berita"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 overflow-y-auto py-10">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all duration-300">
            <div
                class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 rounded-t-2xl flex justify-between items-center text-white">
                <h2 class="text-2xl font-bold text-white tracking-tight">Tambah Galeri Foto</h2>
                <button onclick="closeModal()" class="text-2xl hover:text-gray-200">&times;</button>
            </div>

            <div class="p-6 bg-gray-50">
                <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-5">
                    @csrf
                    <input type="hidden" name="author" value="{{ Auth::user()->name }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Judul Gambar <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="title" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Kategori Kegiatan <span
                                    class="text-red-500">*</span></label>
                            <select name="category" id="add-category" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none bg-white">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Infografis">Infografis</option>
                                <option value="Kegiatan">Kegiatan</option>
                                <option value="Kunjungan Kepala BBWS">Kunjungan Kepala BBWS</option>
                                <option value="Infrastruktur">Infrastruktur</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Tanggal Publikasi</label>
                            <input type="date" name="published_at" value="{{ date('Y-m-d') }}" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none bg-white">
                        </div>

                        <div id="pin-container"
                            class="hidden md:col-span-2 bg-yellow-50 border border-yellow-200 p-4 rounded-xl flex items-center gap-4 transition-all">
                            <input type="checkbox" name="is_pinned" id="is_pinned" value="1"
                                class="w-6 h-6 text-blue-600 rounded cursor-pointer">
                            <div>
                                <label for="is_pinned" class="font-bold text-yellow-800">Pin Gambar Infrastruktur</label>
                                <p class="text-[11px] text-yellow-700">Akan muncul di urutan teratas galeri khusus
                                    Infrastruktur.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50/30 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Upload Gambar <span
                                class="text-red-500">*</span></label>
                        <input name="image" type="file" required class="text-sm">
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center gap-4">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="status" value="published" checked
                                    class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Publish</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="status" value="draft"
                                    class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Draft</span>
                            </label>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeModal()"
                                class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium">Batal</button>
                            <button type="submit"
                                class="px-8 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium shadow-lg hover:bg-blue-700">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div id="modal-edit-gallery"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 overflow-y-auto py-10">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all duration-300 scale-100 opacity-100">
            <div
                class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5 rounded-t-2xl flex justify-between items-center text-white">
                <h2 class="text-2xl font-bold">Edit Galeri Foto</h2>
                <button onclick="closeEditModal()" class="text-2xl hover:text-gray-200">&times;</button>
            </div>

            <div class="p-6 bg-gray-50">
                <form id="form-edit-gallery" action="" method="POST" enctype="multipart/form-data"
                    class="space-y-5">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-1.5 text-gray-700">Judul Gambar</label>
                            <input type="text" id="edit-title" name="title" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1.5 text-gray-700">Kategori</label>
                            <select id="edit-category" name="category" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none bg-white">
                                <option value="Infografis">Infografis</option>
                                <option value="Kegiatan">Kegiatan</option>
                                <option value="Kunjungan Kepala BBWS">Kunjungan Kepala BBWS</option>
                                <option value="Infrastruktur">Infrastruktur</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1.5 text-gray-700">Tanggal Publikasi</label>
                            <input type="date" id="edit-published_at" name="published_at" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none bg-white">
                        </div>

                        <div id="edit-pin-container"
                            class="hidden md:col-span-2 bg-yellow-50 border border-yellow-200 p-4 rounded-xl flex items-center gap-4 transition-all">
                            <input type="hidden" name="is_pinned" value="0">

                            <input type="checkbox" name="is_pinned" id="edit-is_pinned" value="1"
                                class="w-6 h-6 text-indigo-600 rounded cursor-pointer">
                            <div>
                                <label for="edit-is_pinned" class="font-bold text-yellow-800">Pin Gambar
                                    Infrastruktur</label>
                                <p class="text-[11px] text-yellow-700">Gambar ini akan menjadi sorotan utama kategori ini.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg p-4 flex gap-4 items-center">
                        <img id="edit-preview-old" src=""
                            class="w-24 h-16 object-cover rounded border bg-white shadow-sm">
                        <div class="flex-1">
                            <label class="block text-xs font-bold mb-1 text-gray-600">Ganti Gambar (Opsional)</label>
                            <input type="file" name="image" accept="image/*" class="text-xs">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t">
                        <div class="flex gap-4">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" id="edit-status-published" name="status" value="published"
                                    class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700 font-medium">Publish</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" id="edit-status-draft" name="status" value="draft"
                                    class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700 font-medium">Draft</span>
                            </label>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeEditModal()"
                                class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm">Batal</button>
                            <button type="submit"
                                class="px-8 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-medium shadow-lg hover:bg-indigo-700">Update
                                Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-4 px-10 pb-10">
        @if ($galleries->hasPages())
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-200">
                {{ $galleries->links() }}
            </div>
        @endif
    </div>

    <script>
        function openModal() {
            const modal = document.getElementById('popup-tambah-berita');
            modal.classList.replace('hidden', 'flex');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('popup-tambah-berita');
            modal.classList.replace('flex', 'hidden');
            document.body.style.overflow = 'auto';
        }

        document.getElementById('add-category').addEventListener('change', function() {
            const pinContainer = document.getElementById('pin-container');
            if (this.value === 'Infrastruktur') {
                pinContainer.classList.remove('hidden');
            } else {
                pinContainer.classList.add('hidden');
                document.getElementById('is_pinned').checked = false;
            }
        });

        function openEditModal(gallery, url) {
            const modal = document.getElementById('modal-edit-gallery');
            const form = document.getElementById('form-edit-gallery');

            form.action = url;
            document.getElementById('edit-title').value = gallery.title;
            document.getElementById('edit-category').value = gallery.category;


            if (gallery.published_at) {
                let dateVal = gallery.published_at.split('T')[0];
                document.getElementById('edit-published_at').value = dateVal;
            }

            document.getElementById('edit-preview-old').src = "{{ asset('storage') }}/" + gallery.image;

            if (gallery.status === 'published') {
                document.getElementById('edit-status-published').checked = true;
            } else {
                document.getElementById('edit-status-draft').checked = true;
            }

            toggleEditPin(gallery.category, gallery.is_pinned);

            modal.classList.replace('hidden', 'flex');
            document.body.style.overflow = 'hidden';
        }

        function toggleEditPin(category, isPinned) {
            const editPinContainer = document.getElementById('edit-pin-container');
            const editCheckbox = document.getElementById('edit-is_pinned');

            if (category === 'Infrastruktur') {
                editPinContainer.classList.remove('hidden');
                editCheckbox.checked = (isPinned == 1);
            } else {
                editPinContainer.classList.add('hidden');
                editCheckbox.checked = false;
            }
        }

        document.getElementById('edit-category').addEventListener('change', function() {
            toggleEditPin(this.value, 0);
        });

        function closeEditModal() {
            const modal = document.getElementById('modal-edit-gallery');
            modal.classList.replace('flex', 'hidden');
            document.body.style.overflow = 'auto';
        }

        window.onclick = (e) => {
            if (e.target.id === 'popup-tambah-berita') closeModal();
            if (e.target.id === 'modal-edit-gallery') closeEditModal();
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeModal();
                closeEditModal();
            }
        });
    </script>
@endsection
