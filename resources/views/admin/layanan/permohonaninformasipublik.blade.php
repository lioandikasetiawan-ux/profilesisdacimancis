@extends('admin.dashboard.main')
@section('title', 'Permohonan Informasi Publik')
@section('content')
    <div class="pl-10 mt-5 items-center max-w-7xl mx-auto ">
        <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
            <div class="grid grid-cols-3 gap-4 mb-4">
                <div class="flex items-center justify-between col-span-3">
                    <h1 class="text-2xl font-bold leading-tight text-gray-900 dark:text-white">
                        Permohonan Informasi Publik
                    </h1>

                    <div class="flex items-center gap-3 w-full md:w-auto">
                        <form action="{{ route('admin.layanan.informasipublik') }}" method="GET"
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
                            + Tambah Data
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="py-3 px-6">No</th>
                            <th scope="col" class="py-3 px-6">Nama</th>
                            <th scope="col" class="py-3 px-6">NIK</th>
                            <th scope="col" class="py-3 px-6">Email</th>
                            <th scope="col" class="py-3 px-6">File KTP</th>
                            <th scope="col" class="py-3 px-6">File Permohonan Data</th>
                            <th scope="col" class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $index => $item)
                            <tr
                                class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 transition-colors">
                                <td class="py-4 px-6 text-center font-medium">{{ $index + 1 }}</td>
                                <td class="py-4 px-6">
                                    <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $item->name }}</div>
                                    <div class="text-xs text-gray-500 italic">{{ $item->institution }}</div>
                                </td>
                                <td class="py-4 px-6 text-gray-600 dark:text-gray-300">
                                    {{ $item->nik }}
                                </td>
                                <td class="py-4 px-6">
                                    <a href="mailto:{{ $item->email }}" class="text-blue-600 hover:underline">
                                        {{ $item->email }}
                                    </a>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="{{ asset('storage/' . $item->ktp_path) }}" target="_blank"
                                        class="flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        Lihat KTP
                                    </a>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="{{ asset('storage/' . $item->permohonan_path) }}" target="_blank"
                                        class="flex items-center gap-2 text-red-600 hover:text-red-800 font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        Unduh PDF
                                    </a>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button onclick="openViewModal({{ json_encode($item) }})"
                                            class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors"
                                            title="Lihat Detail">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                {{-- Ikon Mata (View/Lihat) --}}
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>

                                        <form action="{{ route('admin.information.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus permohonan {{ $item->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                                                title="Hapus">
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
                                <td colspan="7" class="py-12 text-center text-gray-500 dark:text-gray-400 italic">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 mb-2 text-gray-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        Belum ada data permohonan informasi.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Tambah Data Permohonan --}}
    <div id="modalTambah"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center {{ $errors->any() ? '' : 'hidden' }} z-[50] transition-all duration-300">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all duration-300 scale-100 opacity-100 max-h-[90vh] overflow-y-auto">

            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <h2 class="text-2xl font-bold text-white tracking-tight">Tambah Permohonan Informasi</h2>
                    </div>
                    <button onclick="closeModal()"
                        class="text-white/80 hover:text-white transition-colors duration-200 text-2xl">&times;</button>
                </div>
            </div>

            <div class="p-6 bg-gray-50">
                <form action="{{ route('admin.information.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">Nama Pemohon <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white text-sm">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">NIK <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="nik" value="{{ old('nik') }}"
                                placeholder="Masukkan 16 digit NIK" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Email <span
                                    class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="contoh@mail.com" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">
                                No. HP <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="phone" value="{{ old('phone') }}"
                                placeholder="Contoh: 08123456789" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">
                                Instansi/Perguruan Tinggi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="institution" value="{{ old('institution') }}"
                                placeholder="Nama Instansi atau Kampus" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">
                            Alamat Kantor / Domisili <span class="text-red-500">*</span>
                        </label>
                        <textarea name="address" rows="2" required placeholder="Masukkan alamat lengkap"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white transition-all text-sm">{{ old('address') }}</textarea>
                    </div>

                    {{-- Tujuan --}}
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">
                            Tujuan Penggunaan Informasi <span class="text-red-500">*</span>
                        </label>
                        <select name="tujuan" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white transition-all text-sm">
                            <option value="" disabled {{ old('tujuan') ? '' : 'selected' }}>-- Pilih Tujuan
                                Penggunaan --</option>
                            <option value="Tugas Akhir/Skripsi"
                                {{ old('tujuan') == 'Tugas Akhir/Skripsi' ? 'selected' : '' }}>Tugas Akhir/Skripsi</option>
                            <option value="Penelitian/Riset Akademik"
                                {{ old('tujuan') == 'Penelitian/Riset Akademik' ? 'selected' : '' }}>Penelitian/Riset
                                Akademik</option>
                            <option value="Keperluan Jurnalistik"
                                {{ old('tujuan') == 'Keperluan Jurnalistik' ? 'selected' : '' }}>Keperluan Jurnalistik
                            </option>
                            <option value="Lembaga Swadaya Masyarakat"
                                {{ old('tujuan') == 'Lembaga Swadaya Masyarakat' ? 'selected' : '' }}>Lembaga Swadaya
                                Masyarakat</option>
                            <option value="Pribadi/Perorangan"
                                {{ old('tujuan') == 'Pribadi/Perorangan' ? 'selected' : '' }}>Pribadi/Perorangan</option>
                            <option value="Lainnya" {{ old('tujuan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    {{-- Rincian --}}
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1.5">
                            Rincian Informasi yang Dibutuhkan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="rincian" rows="3" required placeholder="Sebutkan secara rinci dokumen yang Anda minta"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white transition-all text-sm">{{ old('rincian') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-blue-50/30 border border-blue-100 rounded-lg p-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">File KTP <span
                                    class="text-red-500">*</span></label>
                            <label for="ktp-file"
                                class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition-all">
                                <p id="ktp-name-display" class="text-[10px] text-gray-500 font-semibold text-center px-4">
                                    Klik upload KTP</p>
                                <input id="ktp-file" name="ktp_path" type="file" class="hidden" accept="image/*"
                                    onchange="handleFileKtp(this)" required />
                            </label>
                        </div>

                        <div class="bg-blue-50/30 border border-blue-100 rounded-lg p-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">File Permohonan <span
                                    class="text-red-500">*</span></label>
                            <label for="request-file"
                                class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition-all">
                                <p id="request-name-display"
                                    class="text-[10px] text-gray-500 font-semibold text-center px-4">Klik upload dokumen
                                </p>
                                <input id="request-file" name="permohonan_path" type="file" class="hidden"
                                    accept=".pdf" onchange="handleFileRequest(this)" required />
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                        <button type="button" onclick="closeModal()"
                            class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Batal</button>
                        <button type="submit"
                            class="px-8 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 shadow-lg transition-all">Simpan
                            Permohonan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Lihat Data Permohonan --}}
    <div id="modalView"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center hidden z-[50] transition-all duration-300">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all duration-300 scale-100 opacity-100 max-h-[90vh] overflow-y-auto">

            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <h2 class="text-xl font-bold text-white tracking-tight">Detail Permohonan Informasi</h2>
                    </div>
                    <button onclick="closeViewModal()"
                        class="text-white/80 hover:text-white transition-colors duration-200 text-2xl">&times;</button>
                </div>
            </div>

            <div class="p-8 bg-white space-y-6">

                <div class="border-b border-gray-100 pb-3">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nama
                        Pemohon</label>
                    <p id="view_name" class="text-slate-800 font-medium text-base">-</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border-b border-gray-100 pb-3">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">NIK</label>
                        <p id="view_nik" class="text-slate-800 font-medium text-base">-</p>
                    </div>
                    <div class="border-b border-gray-100 pb-3">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Email</label>
                        <p id="view_email" class="text-slate-800 font-medium text-base">-</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border-b border-gray-100 pb-3">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">No. HP</label>
                        <p id="view_phone" class="text-slate-800 font-medium text-base">-</p>
                    </div>
                    <div class="border-b border-gray-100 pb-3">
                        <label
                            class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Instansi</label>
                        <p id="view_institution" class="text-slate-800 font-medium text-base">-</p>
                    </div>
                </div>

                <div class="border-b border-gray-100 pb-3">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Alamat</label>
                    <p id="view_address" class="text-slate-800 leading-relaxed">-</p>
                </div>

                <div class="border-b border-gray-100 pb-3">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tujuan Penggunaan
                        Informasi</label>
                    <p id="view_tujuan" class="text-slate-800 font-medium">-</p>
                </div>

                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Rincian Informasi
                        yang Dibutuhkan</label>
                    <p id="view_rincian" class="text-slate-700 leading-relaxed text-sm">-</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                    <div class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg bg-gray-50">
                        <div class="bg-blue-100 p-2 rounded text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-gray-500">KTP</span>
                            <a id="view_ktp_link" href="#" target="_blank"
                                class="text-blue-600 text-sm hover:underline font-medium">Lihat Gambar</a>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg bg-gray-50">
                        <div class="bg-red-100 p-2 rounded text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-gray-500">Dokumen Permohonan</span>
                            <a id="view_doc_link" href="#" target="_blank"
                                class="text-red-600 text-sm hover:underline font-medium">Lihat PDF</a>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end pt-6">
                    <button type="button" onclick="closeViewModal()"
                        class="px-8 py-2.5 bg-slate-800 text-white rounded-lg text-sm font-medium hover:bg-slate-700 shadow-md transition-all">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterTable() {
            let input = document.getElementById("searchInput");
            let filter = input.value.toLowerCase();

            let table = document.querySelector("table tbody");
            let tr = table.getElementsByTagName("tr");


            for (let i = 0; i < tr.length; i++) {

                let tdTitle = tr[i].getElementsByTagName("td")[2];
                let tdCategory = tr[i].getElementsByTagName("td")[3];

                if (tdTitle || tdCategory) {
                    let titleText = tdTitle ? (tdTitle.textContent || tdTitle.innerText) : "";
                    let categoryText = tdCategory ? (tdCategory.textContent || tdCategory.innerText) : "";

                    if (
                        titleText.toLowerCase().indexOf(filter) > -1 ||
                        categoryText.toLowerCase().indexOf(filter) > -1
                    ) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
        // --- KONFIGURASI MODAL TAMBAH ---
        function openModal() {
            document.getElementById('modalTambah').classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Kunci scroll latar belakang
        }

        function closeModal() {
            document.getElementById('modalTambah').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // --- KONFIGURASI MODAL LIHAT DATA (VIEW ONLY) ---
        function openViewModal(item) {
            const modal = document.getElementById('modalView');

            // Isi Data ke elemen teks (innerText)
            document.getElementById('view_name').innerText = item.name;
            document.getElementById('view_nik').innerText = item.nik;
            document.getElementById('view_email').innerText = item.email;
            document.getElementById('view_phone').innerText = item.phone || '-';
            document.getElementById('view_institution').innerText = item.institution;
            document.getElementById('view_address').innerText = item.address || '-';
            document.getElementById('view_tujuan').innerText = item.tujuan || '-';
            document.getElementById('view_rincian').innerText = item.rincian || '-';

            // Set Link Dokumen
            const ktpLink = document.getElementById('view_ktp_link');
            const docLink = document.getElementById('view_doc_link');

            // Sesuaikan path storage
            ktpLink.href = item.ktp_path ? `/storage/${item.ktp_path}` : '#';
            docLink.href = item.permohonan_path ? `/storage/${item.permohonan_path}` : '#';

            // Sembunyikan link jika file tidak ada
            ktpLink.parentElement.parentElement.style.display = item.ktp_path ? 'flex' : 'none';
            docLink.parentElement.parentElement.style.display = item.permohonan_path ? 'flex' : 'none';

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeViewModal() {
            document.getElementById('modalView').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // --- HANDLER FILE DISPLAY ---
        function handleFileDisplay(input, displayId, defaultText) {
            const display = document.getElementById(displayId);
            if (input.files && input.files.length > 0) {
                display.innerText = input.files[0].name;
                display.classList.add('text-blue-600', 'font-bold');
            } else {
                display.innerText = defaultText;
                display.classList.remove('text-blue-600', 'font-bold');
            }
        }

        // Event listener untuk menutup modal saat klik area luar (backdrop)
        window.onclick = function(event) {
            const modals = ['modalTambah', 'modalEdit', 'modalView'];
            modals.forEach(id => {
                const modal = document.getElementById(id);
                if (event.target == modal) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            });
        }
    </script>
@endsection
