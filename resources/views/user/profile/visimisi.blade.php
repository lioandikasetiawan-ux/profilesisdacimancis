@extends('layout.style')

@section('profile-content')
    <div class="min-h-fit pb-5 px-4 md:pt-10">
        <div class="max-w-6xl mx-auto">

            <div class="text-center mb-16 animate__animated animate__fadeIn pt-10">
                <h2 class="text-blue-600 font-bold tracking-[0.2em] uppercase text-xs mb-3">Profil Balai</h2>
                <h1 class="text-3xl md:text-5xl font-black text-[#001b6e] mb-5 uppercase tracking-tight">Visi, Misi & Fungsi
                </h1>
                <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-12">
                    <div
                        class="bg-[#001b6e] rounded-[2.5rem] p-8 md:p-12 text-white shadow-2xl relative overflow-hidden border-b-8 border-yellow-400">
                        <div class="relative z-10 text-center max-w-4xl mx-auto">
                            {{-- <div
                                class="bg-white/10 w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-6 backdrop-blur-sm">
                                <i data-lucide="eye" class="w-7 h-7 text-yellow-400"></i>

                            </div> --}}
                            <h3 class="text-blue-200 font-bold uppercase tracking-widest text-sm mb-5">Visi BBWS Cimanuk
                                Cisanggarung</h3>
                            <p class="text-xl md:text-3xl font-medium leading-relaxed italic italic">
                                "Terwujudnya kemanfaatan sumber daya air di Wilayah Sungai Cimanuk dan Cisanggarung yang
                                berkelanjutan untuk sebesar-besarnya kesejahteraan rakyat"
                            </p>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/5 rounded-full"></div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div
                        class="bg-white rounded-[2.5rem] p-8 md:p-10 shadow-xl shadow-slate-200/50 border border-slate-100 h-full">
                        <div class="flex items-center gap-4 mb-10">
                            <div class="bg-blue-50 p-3 rounded-xl text-blue-600">
                                <i data-lucide="target" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 uppercase tracking-tight">Misi Utama</h3>
                        </div>

                        <div class="space-y-6 text-justify">
                            @foreach (['Mengkonservasi Sumber daya air secara berkelanjutan.', 'Pendayagunakan Sumber Daya air secara adil serta memenuhi persyaratan kualitas dan kuantitas.', 'Mengendalikan Daya Rusak Air.', 'Memberdayakan dan meningkatkan peran masyarakat dan pemerintah.', 'Meningkatkan keterbukaan data dan informasi pengelolaan sumber daya air.'] as $index => $item)
                                <div class="flex gap-5 group">
                                    <span
                                        class="flex-none w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center text-[#001b6e] text-sm font-bold group-hover:bg-yellow-400 group-hover:text-white transition-all duration-300">
                                        {{ $index + 1 }}
                                    </span>
                                    <p
                                        class="text-slate-600 leading-relaxed text-base group-hover:text-slate-900 transition-colors">
                                        {{ $item }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-8">
                    <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="bg-orange-50 p-3 rounded-xl text-orange-600">
                                <i data-lucide="award" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 uppercase tracking-tight">Tugas Pokok</h3>
                        </div>
                        <p
                            class="text-slate-600 leading-relaxed text-sm italic border-l-4 border-orange-200 pl-4 text-justify">
                            Melaksanakan pengelolaan sumber daya air meliputi penyusunan program, konstruksi, operasi dan
                            pemeliharaan dalam rangka konservasi, pendayagunaan, dan pengendalian daya rusak air.
                        </p>
                    </div>

                    {{-- <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden group shadow-2xl">
                        <div class="relative z-10">
                            <h4
                                class="text-yellow-400 font-bold mb-3 flex items-center gap-2 text-sm uppercase tracking-widest">
                                <i data-lucide="info" class="w-4 h-4"></i> Dasar Hukum
                            </h4>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                Peraturan Menteri Pekerjaan Umum No. 1 Tahun 2025 tentang Organisasi dan Tata Kerja Unit
                                Pelaksana Teknis Kementerian PU.
                            </p>
                        </div>
                        <i data-lucide="gavel"
                            class="absolute -right-2 -bottom-2 w-20 h-20 text-white/5 transform -rotate-12 group-hover:scale-110 transition-transform"></i>
                    </div> --}}
                </div>
            </div>

            <div class="lg:col-span-12 mt-8">
                <div
                    class="bg-white rounded-[3rem] p-8 md:p-12 shadow-2xl shadow-slate-200/60 border border-slate-50 relative overflow-hidden">
                    {{-- Latar Belakang Dekoratif --}}
                    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full blur-3xl -mr-32 -mt-32"></div>

                    <div class="relative z-10">
                        <div
                            class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12 border-b border-slate-100 pb-8">
                            <div class="flex items-center gap-5">
                                <div
                                    class="bg-[#001b6e] p-4 rounded-2xl text-white shadow-lg shadow-blue-200 transform hover:rotate-12 transition-transform">
                                    <i data-lucide="settings" class="w-8 h-8 animate-spin-slow"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl md:text-4xl font-black text-slate-900 uppercase tracking-tight">
                                        Fungsi Kami</h3>
                                    <p class="text-blue-600 font-bold text-xs uppercase tracking-widest mt-1">Uraian Tugas
                                        Berdasarkan Permen PU No. 1/2025</p>
                                </div>
                            </div>
                        </div>

                        {{-- Grid List Fungsi --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-6 text-justify">
                            @php
                                $fungsi = [
                                    'Penyusunan pola pengelolaan sumber daya air dan rencana pengelolaan sumber daya air pada wilayah sungai;',
                                    'Penyusunan program pengelolaan sumber daya air dan rencana kegiatan pengelolaan sumber daya air pada wilayah sungai;',
                                    'Pemantauan dan evaluasi penyelenggaraan/penerapan pola pengelolaan sumber daya air dan rencana pengelolaan sumber daya air;',
                                    'Penyusunan studi kelayakan dan perencanaan teknis/desain/pengembangan sumber daya air;',
                                    'Pelaksanaan pengadaan barang dan jasa serta penetapan pemenang selaku Unit Layanan Pengadaan (ULP);',
                                    'Penyelenggaraan sistem manajemen mutu dan sistem manajemen keselamatan dan kesehatan kerja (SMK3);',
                                    'Pengelolaan sumber daya air yang meliputi konservasi sumber daya air, pendayagunaan sumber daya air, dan pengendalian daya rusak air pada wilayah sungai;',
                                    'Pengelolaan drainase utama perkotaan;',
                                    'Pengelolaan sistem hidrologi;',
                                    'Pengelolaan sistem informasi sumber daya air;',
                                    'Pelaksanaan operasi dan pemeliharaan sumber daya air pada wilayah sungai;',
                                    'Pelaksanaan bimbingan teknis pengelolaan sumber daya air yang menjadi kewenangan provinsi dan kabupaten/kota;',
                                    'Penyusunan dan penyampaian rekomendasi teknis dalam pemberian izin penggunaan sumber daya air dan izin pengusahaan sumber daya air pada wilayah sungai;',
                                    'Fasilitasi kegiatan Tim Koordinasi Pengelolaan Sumber Daya Air;',
                                    'Pemberdayaan masyarakat dalam pengelolaan sumber daya air;',
                                    'Pelaksanaan penyusunan laporan akuntansi keuangan dan akuntansi barang milik negara selaku Unit Akuntansi Wilayah;',
                                    'Pelaksanaan pemungutan, penerimaan dan penggunaan biaya jasa pengelolaan sumber daya air (BJPSDA) sesuai dengan ketentuan peraturan perundang-undangan;',
                                    'Pelaksanaan urusan tata usaha dan rumah tangga balai serta komunikasi publik;',
                                    'Penyusunan perjanjian kinerja dan laporan kinerja Balai; dan',
                                    'Menyelenggarakan pemantauan dan pengawasan penggunaan sumber daya air dan penyidikan tindak pidana bidang sumber daya air.',
                                ];
                            @endphp

                            @foreach ($fungsi as $f)
                                <div class="flex gap-4 items-start group">
                                    <div
                                        class="mt-2 flex-none w-2 h-2 rounded-full bg-yellow-400 group-hover:scale-150 group-hover:bg-[#001b6e] transition-all duration-300">
                                    </div>
                                    <p
                                        class="text-slate-600 leading-relaxed text-sm group-hover:text-slate-900 transition-colors">
                                        {{ $f }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Footer Keterangan Hukum --}}
                        {{-- <div class="mt-12 p-6 bg-slate-50 rounded-2xl border-l-4 border-[#001b6e] shadow-inner">
                            <p class="text-xs md:text-sm text-slate-500 leading-relaxed">
                                Berdasarkan <strong>Peraturan Menteri Pekerjaan Umum Nomor 1 Tahun 2025</strong> tentang
                                Organisasi dan Tata Kerja Unit Pelaksana Teknis di Kementerian Pekerjaan Umum, pelaksanaan
                                tugas, fungsi, dan kewenangan BBWS Cimanuk Cisanggarung dilaksanakan sesuai ketentuan
                                peraturan perundang-undangan yang berlaku.
                            </p>
                        </div> --}}
                        <div
                            class="bg-slate-900 rounded-[2.5rem] mt-10 p-8 text-white relative overflow-hidden group shadow-2xl">
                            <div class="relative z-10">
                                <h4
                                    class="text-yellow-400 font-bold mb-3 flex items-center gap-2 text-sm uppercase tracking-widest">
                                    <i data-lucide="info" class="w-4 h-4"></i> Dasar Hukum
                                </h4>
                                <p class="text-xs text-slate-400 leading-relaxed text-justify">
                                    Peraturan Menteri Pekerjaan Umum Nomor 1 Tahun 2025</strong> tentang
                                    Organisasi dan Tata Kerja Unit Pelaksana Teknis di Kementerian Pekerjaan Umum,
                                    pelaksanaan
                                    tugas, fungsi, dan kewenangan BBWS Cimanuk Cisanggarung dilaksanakan sesuai ketentuan
                                    peraturan perundang-undangan yang berlaku.
                                </p>
                            </div>
                            <i data-lucide="gavel"
                                class="absolute -right-2 -bottom-2 w-20 h-20 text-white/5 transform -rotate-12 group-hover:scale-110 transition-transform"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();

            @if (session('success'))
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top',
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true,
                    background: 'rgba(255, 255, 255, 0.9)',
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown animate__faster'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp animate__faster'
                    }
                });

                Toast.fire({
                    icon: 'success',
                    iconColor: '#001b6e',
                    title: `<span class="text-[#001b6e] font-bold px-2">${"{{ session('success') }}"}</span>`,
                    customClass: {
                        popup: 'rounded-full shadow-2xl border border-[#001b6e]/10 backdrop-blur-md py-2 px-6 mt-4',
                    }
                });
            @endif
        });
    </script>
@endsection
