<div id="gratifikasiModal" class="fixed inset-0 z-[9999] hidden overflow-y-auto" aria-labelledby="modal-title"
    role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div
            class="relative transform overflow-hidden rounded-[2.5rem] bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border-4 border-rose-600">

            <div class="relative h-48 bg-slate-100 overflow-hidden">
                <img src="/images/sop2.jpg" class="w-full h-full object-cover object-top opacity-30"
                    alt="SOP Background">
                <div class="absolute inset-0 bg-gradient-to-b from-rose-700/80 to-white"></div>

                <div class="absolute top-6 left-6 flex items-center gap-4">
                    <img src="/images/logo_kemenpu.png" class="h-12" alt="Logo KemenPU">
                    <div class="px-4 py-2 bg-white rounded-full shadow-md">
                        <span class="text-rose-700 font-black text-xs uppercase tracking-widest">Zona Integritas</span>
                    </div>
                </div>

                <button onclick="closeGratifikasiModal()"
                    class="absolute top-6 right-6 text-white hover:text-rose-200 transition">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-10 -mt-16 relative bg-white rounded-t-[2.5rem]">
                <div class="text-center mb-10">
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter mb-3" id="modal-title">
                        Bersama Lawan <span class="text-rose-600">Gratifikasi</span>
                    </h3>
                    <p class="text-lg text-slate-600 font-medium">BBWS Cimanuk Cisanggarung berkomitmen penuh pada
                        pelayanan yang bersih, transparan, dan akuntabel.</p>
                </div>

                <div
                    class="bg-rose-50 border-2 border-rose-200 rounded-3xl p-8 flex items-start gap-6 mb-10 shadow-inner">
                    <div class="bg-rose-600 text-white p-4 rounded-full shrink-0 shadow-lg">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-rose-950 mb-2">Pemberitahuan Penting!</h4>
                        <p class="text-sm text-rose-800 leading-relaxed font-semibold">Seluruh layanan di BBWS Cimanuk
                            Cisanggarung, termasuk permohonan informasi dan bantuan alat berat, dilaksanakan sesuai SOP
                            yang berlaku <span class="text-rose-950 font-black">TANPA DIPUNGUT BIAYA (GRATIS)</span>.
                            Tolak dan laporkan segala bentuk pemberian suap, hadiah, atau gratifikasi dalam bentuk
                            apapun.</p>
                    </div>
                </div>

                <div class="text-center">
                    <button onclick="closeGratifikasiModal()"
                        class="px-12 py-4 bg-rose-600 hover:bg-rose-700 text-white font-black rounded-2xl shadow-xl transition-all active:scale-95 uppercase tracking-wider text-lg">
                        Saya Mengerti & Setuju
                    </button>
                    <p class="text-xs text-slate-400 mt-4 italic">Modal ini tidak akan muncul lagi dalam 24 jam ke depan
                        setelah Anda menyetujuinya.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk menampilkan modal
    function showGratifikasiModal() {
        const modal = document.getElementById('gratifikasiModal');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden'); // Disable scrolling behind modal
    }

    // Fungsi untuk menutup modal
    function closeGratifikasiModal() {
        const modal = document.getElementById('gratifikasiModal');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden'); // Re-enable scrolling
        setCookie('gratifikasi_seen', 'true', 1); // Set cookie selama 1 hari
    }

    // Fungsi Helper untuk mengatur Cookie
    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            let date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/; SameSite=Strict";
    }

    // Fungsi Helper untuk mengambil Cookie
    function getCookie(name) {
        let nameEQ = name + "=";
        let ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    // Periksa Cookie saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        // Jika cookie belum ada, tampilkan modal
        if (!getCookie('gratifikasi_seen')) {
            // Beri sedikit delay agar transisi terasa halus
            setTimeout(showGratifikasiModal, 1000);
        }
    });
</script>
