@extends('layout.style')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-5 flex flex-col items-center text-center lg:text-left lg:items-start">
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-4 relative">
                    <span class="bg-clip-text text-[#001b6e]">
                        Permohonan Informasi Publik
                    </span>
                </h1>
                <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>
                <p class="text-slate-600 mb-8 pt-5">Silahkan scan QR Code di bawah ini atau isi formulir di samping untuk
                    mengajukan permohonan data.</p>

                <div
                    class="bg-white p-6 shadow-2xl rounded-[2rem] border border-slate-100 transition-transform hover:scale-105 duration-300">
                    <img src="{{ asset('images/qrpermohonaninformasi.png') }}" alt="QR Permohonan Data"
                        class="w-64 h-auto mb-4">
                    <div class="bg-[#001b6e] text-white py-3 px-6 rounded-xl text-center font-bold">
                        Formulir Permohonan Data
                    </div>
                </div>
                <div class="mt-8 md:mt-12 space-y-4 w-full px-10 pt-5 md:px-0">
                    <h3 class="font-bold text-slate-800 border-l-4 border-yellow-400 pl-3 uppercase">Kontak Kami</h3>
                    <div class="flex items-start gap-4 text-sm text-slate-600">
                        <i data-lucide="phone" class="w-5 h-5 text-blue-600"></i>
                        <span>+628131581737 / 08131581737</span>
                    </div>
                    <div class="flex items-start gap-4 text-sm text-slate-600">
                        <i data-lucide="mail" class="w-5 h-5 text-blue-600"></i>
                        <span>bbwscimanuk@pu.go.id<br>ppidcimancic@gmail.com</span>
                    </div>
                </div>
            </div>

            <div id="permohonan-informasi"
                class="lg:col-span-7 bg-white shadow-xl rounded-[2rem] border border-slate-50 p-8 lg:p-10">
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-slate-800">Isi Formulir Online</h3>
                    <p class="text-sm text-slate-500">Lengkapi data diri Anda dengan benar untuk mempercepat proses
                        verifikasi.</p>
                </div>

                <form action="{{ route('admin.information.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap (sesuai KTP)</label>
                            <input type="text" name="name" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                placeholder="Masukkan nama...">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor KTP / NIK</label>
                            <input type="text" name="nik" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                placeholder="16 digit angka...">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat Email</label>
                            <input type="email" name="email" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                placeholder="contoh@mail.com">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Pekerjaan / Instansi</label>
                            <input type="text" name="institution" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                placeholder="Nama kampus atau instansi">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nomor HP <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="phone" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                placeholder="Contoh: 08123456789">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Alamat Domisili <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="address" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                placeholder="Masukkan alamat lengkap">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Rincian Informasi yang
                            Dibutuhkan</label>
                        <textarea name="rincian" rows="3" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                            placeholder="Jelaskan secara spesifik data apa yang Anda minta..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Tujuan Penggunaan Data</label>
                        <select name="tujuan" required
                            class="w-full px-4 py-3.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white text-slate-600 text-sm md:text-base appearance-none transition-all cursor-pointer">
                            <option value="">-- Pilih Tujuan --</option>
                            <option value="Tugas Akhir/Skripsi">Tugas Akhir/Skripsi</option>
                            <option value="Penelitian/Riset
                                Akademik">Penelitian/Riset
                                Akademik</option>
                            <option value="Keperluan Jurnalistik">Keperluan Jurnalistik</option>
                            <option value="Lembaga Swadaya
                                Masyarakat">Lembaga Swadaya
                                Masyarakat</option>
                            <option value="Pribadi/Perorangan">Pribadi/Perorangan</option>
                            <option value="lainnya">Lainnya</option>

                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-2">
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">
                                Upload KTP <span class="text-red-500">*</span>
                            </label>
                            <div
                                class="border-2 border-dashed border-slate-300 rounded-2xl p-6 bg-slate-50 hover:bg-slate-100 transition">
                                <div class="flex flex-col items-center justify-center text-center space-y-2">
                                    <i data-lucide="image" class="w-8 h-8 text-slate-400"></i>
                                    <p class="text-sm text-slate-600">
                                        <span class="font-semibold text-blue-600">Pilih foto KTP</span>
                                    </p>
                                    <p class="text-xs text-slate-400 uppercase">
                                        JPG, PNG (Max. 2MB)
                                    </p>
                                    <input type="file" name="ktp_path" accept="image/*" required
                                        class="mt-3 text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-700">
                                File Surat Permohonan <span class="text-red-500">*</span>
                            </label>

                            <div
                                class="border-2 border-dashed border-slate-300 rounded-2xl p-6 bg-slate-50 hover:bg-slate-100 transition">
                                <div class="flex flex-col items-center justify-center text-center space-y-2">
                                    <i data-lucide="file-text" class="w-8 h-8 text-slate-400"></i>
                                    <p class="text-sm text-slate-600">
                                        <span class="font-semibold text-blue-600">Pilih file PDF</span>
                                    </p>
                                    <p class="text-xs text-slate-400 uppercase">
                                        PDF Only (Max. 5MB)
                                    </p>
                                    <input type="file" name="permohonan_path" accept=".pdf" required
                                        class="mt-3 text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Tombol Kirim --}}
                    <div class="pt-4">
                        <button type="submit"
                            class="w-full bg-[#001b6e] hover:bg-blue-800 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all flex justify-center items-center gap-2 group">
                            <i data-lucide="send"
                                class="w-5 h-5 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                            Kirim Permohonan
                        </button>
                        <p class="text-[11px] text-slate-400 mt-4 text-center italic leading-relaxed">
                            *Dengan mengirim formulir ini, Anda menyetujui ketentuan pelayanan informasi di BBWS Cimanuk
                            Cisanggarung.
                        </p>
                    </div>
                </form>
            </div>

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
        window.onscroll = function() {
            if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                backToTopButton.classList.remove("opacity-0", "translate-y-10", "invisible");
                backToTopButton.classList.add("opacity-100", "translate-y-0", "visible");
            } else {
                backToTopButton.classList.add("opacity-0", "translate-y-10", "invisible");
                backToTopButton.classList.remove("opacity-100", "translate-y-0", "visible");
            }
        };

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
@endsection
