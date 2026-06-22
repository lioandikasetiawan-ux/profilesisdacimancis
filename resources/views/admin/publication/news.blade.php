@extends('admin.dashboard.main')
@section('title', 'Kelola Berita')
@section('content')

    <div class="pl-10 mt-5 items-center max-w-7xl mx-auto">
        <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">

            {{-- Notifikasi Sukses --}}
            @if (session('success'))
                <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200"
                    role="alert">
                    <span class="font-medium">Sukses!</span> {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div class="flex items-center justify-between col-span-3">
                    <h1 class="text-2xl font-bold leading-tight text-gray-900 dark:text-white"> Kelola Berita </h1>
                    <div class="flex">

                        <form action="{{ route('admin.publication.news') }}" method="GET"
                            class="relative w-full md:w-64 mr-3">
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
                            + Tambah Berita
                        </button>
                    </div>

                </div>
            </div>

            <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="py-3 px-6">No</th>
                            <th scope="col" class="py-3 px-6">Judul</th>
                            <th scope="col" class="py-3 px-6">Gambar</th>
                            <th scope="col" class="py-3 px-6">Tanggal</th>
                            <th scope="col" class="py-3 px-6">Penulis</th>
                            <th scope="col" class="py-3 px-6">Kategori</th>
                            <th scope="col" class="py-3 px-6">Tag</th>
                            <th scope="col" class="py-3 px-6">Status</th>
                            <th scope="col" class="py-3 px-6">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($news as $item)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50">
                                <td class="py-4 px-6">
                                    {{ ($news->currentPage() - 1) * $news->perPage() + $loop->iteration }}
                                </td>
                                <td class="py-4 px-6 font-medium text-gray-900 dark:text-white">
                                    {{ Str::limit($item->title, 40) }}</td>
                                <td class="py-4 px-6">
                                    @if ($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="Berita"
                                            class="w-16 h-10 object-cover rounded-md">
                                    @else
                                        <div
                                            class="w-16 h-10 bg-gray-200 rounded-md flex items-center justify-center text-[10px]">
                                            No Image</div>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-xs">
                                    {{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d M Y') }}</td>
                                <td class="py-4 px-6">{{ $item->author }}</td>
                                <td class="py-4 px-6"><span class="text-xs"> {{ $item->category }}</span></td>
                                <td class="py-4 px-6">
                                    @if ($item->tagcategory == 'hot_news')
                                        <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded border border-red-200 uppercase">
    						<i data-lucide="flame" class="w-3.5 h-3.5"></i>
    						<span>Hot</span>
					</span>
                                    @else
                                        <span
                                            class="bg-blue-100 text-blue-800 text-[10px] font-medium px-2 py-0.5 rounded border border-blue-200 uppercase">Standard</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <span
                                        class="{{ $item->status == 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} text-[10px] font-semibold px-2 py-0.5 rounded">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 flex items-center gap-3">
                                    <button onclick="openEditModal({{ json_encode($item) }})"
                                        class="text-blue-600 hover:text-blue-900 font-medium text-sm">Edit</button>

                                    <form action="{{ route('admin.publication.news.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-900 font-medium text-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-10 text-gray-500">Belum ada data berita.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH BERITA --}}
    <div id="popup-tambah-berita"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center {{ $errors->any() ? '' : 'hidden' }} z-50 transition-all duration-300">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all duration-300 scale-100 opacity-100 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 p-2 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 12h8v4H7v-4z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white tracking-tight">Tambah Berita Baru</h2>
                    </div>
                    <button onclick="closeModal()" class="text-white/80 hover:text-white transition-colors duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-6 bg-gray-50">
                <form action="{{ route('admin.publication.news.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-5">
                    @csrf
                    <input type="hidden" name="author" value="{{ Auth::user()->name }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Judul Berita <span
                                    class="text-red-500 ml-1">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Kategori</label>
                            <select name="category" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                                <option value="Aboretum">Aboretum</option>
                                <option value="Balai Berita">Balai Berita</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Tag Berita</label>
                            <select name="tagcategory" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white font-medium">
                                <option value="standard">Standard</option>
                                <option value="hot_news">Hot News</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Deskripsi <span
                                class="text-red-500 ml-1">*</span></label>
                        <textarea name="content" rows="4" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white resize-none"></textarea>
                    </div>

                    <div class="bg-blue-50/30 border border-blue-100 rounded-lg p-4 text-center">
                        <label class="block text-gray-700 text-sm font-semibold mb-2 text-left">Upload Gambar</label>
                        <input name="image" type="file" class="w-full text-sm text-gray-500" accept="image/*" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center gap-4">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="status" value="published" checked>
                                <span class="ml-2 text-sm text-gray-700">Publish</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="status" value="draft">
                                <span class="ml-2 text-sm text-gray-700">Draft</span>
                            </label>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeModal()"
                                class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium">Batal</button>
                            <button type="submit"
                                class="px-8 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium shadow-lg">Simpan
                                Berita</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT BERITA --}}
    <div id="edit-berita"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden flex items-center justify-center z-50 transition-all duration-300">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all duration-300 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 p-2 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white tracking-tight">Edit Berita</h2>
                    </div>
                    <button onclick="closeModal()" class="text-white/80 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-6 bg-gray-50">
                <form id="form-edit" action="" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT') 

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Judul Berita</label>
                            <input type="text" id="edit-title" name="title" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Kategori</label>
                            <select id="edit-category" name="category" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">
                                <option value="Aboretum">Aboretum</option>
                                <option value="Balai Berita">Balai Berita</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Tag Berita</label>
                            <select id="edit-tagcategory" name="tagcategory" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">
                                <option value="standard">Standard</option>
                                <option value="hot_news">Hot News</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Deskripsi</label>
                        <textarea id="edit-content" name="content" rows="4" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3"></textarea>
                    </div>

                    <div class="bg-gray-100 border rounded-lg p-4">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Ganti Gambar (Opsional)</label>
                        <input name="image" type="file" class="w-full text-sm">
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center gap-4">
                            <label class="inline-flex items-center">
                                <input type="radio" id="status-pub" name="status" value="published">
                                <span class="ml-2 text-sm">Publish</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" id="status-draft" name="status" value="draft">
                                <span class="ml-2 text-sm">Draft</span>
                            </label>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeModal()"
                                class="px-6 py-2.5 bg-white border rounded-lg text-sm">Batal</button>
                            <button type="submit"
                                class="px-8 py-2.5 bg-indigo-600 text-white rounded-lg text-sm shadow-lg">Update
                                Berita</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-4 px-10 pb-10">
        @if ($news->hasPages())
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                {{ $news->links() }}
            </div>
        @endif
    </div>

    <script>
        function openModal() {
            document.getElementById('popup-tambah-berita').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('popup-tambah-berita').classList.add('hidden');
            document.getElementById('edit-berita').classList.add('hidden');
        }

        function openEditModal(item) {
            document.getElementById('edit-title').value = item.title;
            document.getElementById('edit-category').value = item.category;
            document.getElementById('edit-tagcategory').value = item.tagcategory;
            document.getElementById('edit-content').value = item.content;

            if (item.status === 'published') {
                document.getElementById('status-pub').checked = true;
            } else {
                document.getElementById('status-draft').checked = true;
            }

            const formEdit = document.getElementById('form-edit');
            
            // Menggunakan helper route Laravel untuk keamanan path
            // Placeholder :id akan diganti dengan ID asli dari item
            let url = "{{ route('admin.publication.news.update', ':id') }}";
            formEdit.action = url.replace(':id', item.id);

            document.getElementById('edit-berita').classList.remove('hidden');
        }
    </script>
@endsection