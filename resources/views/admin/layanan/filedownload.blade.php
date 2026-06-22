@extends('admin.dashboard.main')
@section('title', 'File Download')

@section('content')
    <div class="pl-10 mt-5 items-center max-w-7xl mx-auto">
        <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
            <div class="flex flex-col md:flex-row items-center justify-between col-span-3 gap-4 mb-10">
                <h1 class="text-2xl font-bold leading-tight text-gray-900 dark:text-white">
                    File Download
                </h1>

                <div class="flex items-center gap-3 w-full md:w-auto">
                    <form action="{{ route('admin.layanan.filedownload') }}" method="GET"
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
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none shrink-0">
                        + Tambah Data
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="py-3 px-6">No</th>
                            <th scope="col" class="py-3 px-6">file</th>
                            <th scope="col" class="py-3 px-6">Link Website Terkait</th>
                            <th scope="col" class="py-3 px-6">Judul</th>
                            <th scope="col" class="py-3 px-6">Kategori-posisi</th>
                            <th scope="col" class="py-3 px-6">Author</th>
                            <th scope="col" class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $index => $item)
                            <tr
                                class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 text-center">
                                    {{ ($requests->currentPage() - 1) * $requests->perPage() + $loop->iteration }}</td>

                                <td class="py-4 px-6">
                                    @if ($item->type === 'download' && $item->file_path)
                                        <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank"
                                            class="text-blue-600 hover:underline flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            Lihat File
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="py-4 px-6">
                                    @if ($item->type === 'link' && $item->related_link)
                                        <a href="{{ $item->related_link }}" target="_blank"
                                            class="text-indigo-600 hover:underline truncate inline-block max-w-[150px]">
                                            {{ $item->related_link }}
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="py-4 px-6 font-medium text-gray-900 dark:text-white">
                                    {{ $item->title }}
                                </td>
                                <td class="py-4 px-6">
                                    <span
                                        class="block text-xs font-semibold text-gray-500 uppercase">{{ $item->category }}</span>
                                    <span class="text-sm italic text-gray-400">{{ $item->type }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    {{ $item->author }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex justify-center gap-3">
                                        <button onclick="openEditModal({{ json_encode($item) }})"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>

                                        <form action="{{ route('admin.file.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-gray-500 italic">Belum ada data tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}
    <div id="modalTambah"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center {{ $errors->any() ? '' : 'hidden' }} z-[50] transition-all duration-300">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all duration-300 scale-100 opacity-100 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-white tracking-tight">Tambah Data Download</h2>
                    <button onclick="closeModal()" class="text-white/80 hover:text-white text-2xl">&times;</button>
                </div>
            </div>

            <div class="p-6 bg-gray-50">
                <form action="{{ route('admin.file.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-5">
                    @csrf
                    <input type="hidden" name="author" value="{{ Auth::user()->name }}">

                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Nama file/download <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Judul download"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Jenis/Posisi Download</label>
                            <select name="type" id="type_add" onchange="toggleInputs('add')" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white">
                                <option value="download" {{ old('type') == 'download' ? 'selected' : '' }}>Download
                                </option>
                                <option value="link" {{ old('type') == 'link' ? 'selected' : '' }}>Click Here</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Kategori Download</label>
                            <select name="category" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white">
                                <option value="Peta Infrastruktur SDA">Peta Infrastruktur SDA</option>
                                <option value="Informasi Serta Merta">Informasi Serta Merta</option>
                                <option value="Informasi Berkala">Informasi Berkala</option>
                                <option value="Informasi Setiap Saat">Informasi Setiap Saat</option>
                                <option value="Profile Balai">Profile Balai</option>
                                <option value="Diffusion-Majalah Balai">Diffusion-Majalah Balai</option>
                                <option value="Formulir Pendaftaran">Formulir Pendaftaran</option>
                            </select>
                        </div>
                    </div>

                    <div id="upload_field_add" class="bg-blue-50/30 border border-blue-100 rounded-lg p-4">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Upload File <span
                                class="text-red-500">*</span></label>
                        <label for="dropzone-file"
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition-all">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <p id="file-name" class="text-sm text-gray-500 font-semibold text-center px-4">Klik untuk
                                    upload file</p>
                                <p class="text-xs text-gray-400 mt-1">PDF, DOCX, ZIP (Max. 5MB)</p>
                            </div>
                            <input id="dropzone-file" name="file_path" type="file" class="hidden"
                                onchange="handleFileChange(this)" />
                        </label>
                    </div>

                    <div id="link_field_add" class="hidden">
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Link / Website Terkait <span
                                class="text-red-500">*</span></label>
                        <input type="url" name="related_link" id="related_link_add"
                            value="{{ old('related_link') }}" placeholder="https://example.com"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                        <button type="button" onclick="closeModal()"
                            class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm">Batal</button>
                        <button type="submit"
                            class="px-8 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 shadow-lg">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div id="modalEdit"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center hidden z-[50] transition-all duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-white tracking-tight">Edit Data Download</h2>
                    <button onclick="closeEditModal()" class="text-white/80 hover:text-white text-2xl">&times;</button>
                </div>
            </div>

            <div class="p-6 bg-gray-50">
                <form id="formEdit" action="" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Nama file/download</label>
                        <input type="text" name="title" id="edit_title" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Jenis/Posisi</label>
                            <select name="type" id="edit_type" onchange="toggleInputs('edit')" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">
                                <option value="download">Download</option>
                                <option value="link">Click Here</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Kategori</label>
                            <select name="category" id="edit_category" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">
                                <option value="Peta Infrastruktur SDA">Peta Infrastruktur SDA</option>
                                <option value="Informasi Serta Merta">Informasi Serta Merta</option>
                                <option value="Informasi Berkala">Informasi Berkala</option>
                                <option value="Informasi Setiap Saat">Informasi Setiap Saat</option>
                                <option value="Profile Balai">Profile Balai</option>
                                <option value="Diffusion-Majalah Balai">Diffusion-Majalah Balai</option>
                                <option value="Formulir Pendaftaran">Formulir Pendaftaran</option>
                            </select>
                        </div>
                    </div>

                    <div id="upload_field_edit" class="bg-grey-50/30 border border-blue-100 rounded-lg p-4">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Ganti File (Kosongkan jika
                            tetap)</label>
                        <input type="file" name="file_path"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-50 file:text-blue-600" />
                    </div>

                    <div id="link_field_edit" class="hidden">
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Link Terkait</label>
                        <input type="url" name="related_link" id="edit_related_link"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                        <button type="button" onclick="closeEditModal()"
                            class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm">Batal</button>
                        <button type="submit"
                            class="px-8 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 shadow-lg">Update
                            Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="mt-4 px-10 pb-10">
        @if ($requests->hasPages())
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                {{ $requests->links() }}
            </div>
        @endif
    </div>

    <script>
        function toggleInputs(mode) {
            const type = (mode === 'add') ? document.getElementById('type_add').value : document.getElementById('edit_type')
                .value;
            const uploadField = document.getElementById(mode === 'add' ? 'upload_field_add' : 'upload_field_edit');
            const linkField = document.getElementById(mode === 'add' ? 'link_field_add' : 'link_field_edit');
            const fileInput = document.getElementById('dropzone-file');
            const linkInput = document.getElementById(mode === 'add' ? 'related_link_add' : 'edit_related_link');

            if (type === 'download') {
                uploadField.classList.remove('hidden');
                linkField.classList.add('hidden');
                if (mode === 'add') fileInput.required = true;
                linkInput.required = false;
            } else {
                uploadField.classList.add('hidden');
                linkField.classList.remove('hidden');
                if (mode === 'add') fileInput.required = false;
                linkInput.required = true;
            }
        }

        function openModal() {
            document.getElementById('modalTambah').classList.remove('hidden');
            toggleInputs('add');
        }

        function closeModal() {
            document.getElementById('modalTambah').classList.add('hidden');
        }

        function openEditModal(item) {
            const form = document.getElementById('formEdit');
            form.action = `/admin/filedownload/${item.id}`;
            document.getElementById('edit_title').value = item.title || '';
            document.getElementById('edit_type').value = item.type || 'download';
            document.getElementById('edit_category').value = item.category || '';
            document.getElementById('edit_related_link').value = item.related_link || '';
            toggleInputs('edit');
            document.getElementById('modalEdit').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('modalEdit').classList.add('hidden');
        }

        function handleFileChange(input) {
            const fileNameDisplay = document.getElementById('file-name');
            if (input.files && input.files.length > 0) {
                fileNameDisplay.innerText = input.files[0].name;
                fileNameDisplay.classList.add('text-blue-600', 'font-bold');
            } else {
                fileNameDisplay.innerText = "Klik untuk upload file";
                fileNameDisplay.classList.remove('text-blue-600', 'font-bold');
            }
        }


        window.onclick = function(event) {
            if (event.target.id == 'modalTambah') closeModal();
            if (event.target.id == 'modalEdit') closeEditModal();
        }
    </script>
@endsection
