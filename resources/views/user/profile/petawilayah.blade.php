@extends('layout.style')

@section('content')
    <section class="relative py-6 md:py-16 px-4 overflow-hidden min-h-fit">
        <div class="absolute inset-0"></div>

        <div class="absolute top-0 left-0 w-72 h-72 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob">
        </div>
        <div
            class="absolute top-0 right-0 w-72 h-72  rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute bottom-0 left-1/2 w-72 h-72 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-4000">
        </div>

        <div
            class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cdefs%3E%3Cpattern id=\'grid\' width=\'60\' height=\'60\' patternUnits=\'userSpaceOnUse\'%3E%3Cpath d=\'M 60 0 L 0 0 0 60\' fill=\'none\' stroke=\'rgba(37,99,235,0.05)\' stroke-width=\'1\'/%3E%3C/pattern%3E%3C/defs%3E%3Crect width=\'100%25\' height=\'100%25\' fill=\'url(%23grid)\'/%3E%3C/svg%3E')] opacity-40">
        </div>

        <div class="max-w-7xl mx-auto relative">
            <div class="text-center mb-16 animate__animated animate__fadeIn">
                <h2 class="text-blue-600 font-bold tracking-[0.2em] uppercase text-xs mb-3">Profil Balai</h2>
                <h1 class="text-4xl md:text-5xl font-black text-[#001b6e] mb-5 uppercase tracking-tight">Peta Wilayah Kerja
                </h1>
                <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div class="relative group">
                <div
                    class="absolute -inset-1 bg-gradient-to-r from-blue-600 via-cyan-600 to-sky-600 rounded-2xl blur-xl opacity-20 group-hover:opacity-30 transition duration-1000">
                </div>

                <div class="relative bg-white rounded-2xl shadow-2xl overflow-hidden">
                    <div class="h-2 bg-gradient-to-r from-blue-600 via-cyan-500 to-sky-500"></div>

                    <div class="p-6 md:p-10 lg:p-12">
                        <div class="relative rounded-xl overflow-hidden bg-gradient-to-br from-slate-50 to-white border border-slate-200/80 cursor-zoom-in"
                            onclick="openFullscreen('{{ asset('images/petawilayah.jpeg') }}')">

                            <div
                                class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out">
                            </div>

                            <img src="{{ asset('images/petawilayah.jpeg') }}" alt="Peta Wilayah BBWS Cimanuk-Cisanggarung"
                                class="w-full h-auto transform transition-transform duration-700 group-hover:scale-[1.02]"
                                loading="lazy">

                            <div
                                class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300 flex items-center justify-center">
                                <div
                                    class="opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 p-3 rounded-full shadow-xl">
                                    <i data-lucide="maximize-2" class="w-6 h-6 text-blue-600"></i>
                                </div>
                            </div>
                        </div>

                        <p class="mt-4 text-center text-slate-500 text-sm italic">
                            Klik gambar untuk memperbesar
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="fullscreenModal" class="fixed inset-0 z-[9999] hidden bg-black/95 flex items-center justify-center p-4 md:p-8"
        onclick="closeFullscreen()">

        <button class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors" aria-label="Close modal">
            <i class="fas fa-times-circle text-4xl"></i>
        </button>

        <img id="fullscreenImage" src="{{ asset('images/petawilayah.jpeg') }}"
            class="max-w-full max-h-full object-contain shadow-2xl animate-fade-in-up" onclick="event.stopPropagation()">
    </div>
@endsection

@push('styles')
    <style>
        @keyframes blob {

            0%,
            100% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.3s ease-out forwards;
        }
    </style>
@endpush

@push('scripts')
    <script>
        function openFullscreen(src) {
            const modal = document.getElementById('fullscreenModal');
            const img = document.getElementById('fullscreenImage');

            img.src = src;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden'; // Lock scroll
        }

        function closeFullscreen() {
            const modal = document.getElementById('fullscreenModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto'; // Unlock scroll
        }

        // Close on ESC key
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeFullscreen();
        });
    </script>
@endpush
