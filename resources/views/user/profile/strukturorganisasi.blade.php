@extends('layout.style')

@section('content')
    <main class="relative py-6 md:py-16 px-4 overflow-hidden min-h-fit">
        {{-- Decorative Background Blobs --}}
        <div class="absolute inset-0 pointer-events-none">
            <div
                class="absolute top-0 left-0 w-72 h-72 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob">
            </div>
            <div
                class="absolute top-0 right-0 w-72 h-72 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute bottom-0 left-1/2 w-72 h-72 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-4000">
            </div>
            <div
                class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M 60 0 L 0 0 0 60\' fill=\'none\' stroke=\'rgba(37,99,235,0.05)\' stroke-width=\'1\'/%3E%3C/svg%3E')] opacity-40">
            </div>
        </div>

        <div class="max-w-7xl mx-auto relative">
            {{-- Section Header --}}
            <header class="text-center mb-16 animate__animated animate__fadeIn">
                <h2 class="text-blue-600 font-bold tracking-[0.2em] uppercase text-xs mb-3">Profil Balai</h2>
                <h1 class="text-4xl md:text-5xl font-black text-[#001b6e] mb-5 uppercase tracking-tight">
                    Struktur Organisasi
                </h1>
                <div class="h-1.5 w-20 bg-yellow-400 mx-auto rounded-full"></div>
            </header>

            {{-- Image Container --}}
            <article class="relative group max-w-5xl mx-auto">
                <div
                    class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-sky-600 rounded-2xl blur-xl opacity-20 group-hover:opacity-40 transition duration-1000">
                </div>

                <div class="relative bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-100">
                    <div class="h-2 bg-gradient-to-r from-blue-600 via-cyan-500 to-sky-500"></div>

                    <div class="p-4 md:p-8">
                        <div class="relative rounded-xl overflow-hidden cursor-zoom-in group/img bg-slate-50"
                            onclick="openFullView()">

                            {{-- Shine Effect --}}
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover/img:translate-x-full transition-transform duration-1000">
                            </div>

                            <img src="{{ asset('/images/organisasi4.png') }}" id="orgStructureImage"
                                alt="Struktur Organisasi BBWS Cimanuk-Cisanggarung"
                                class="w-full h-auto transform transition-transform duration-700 group-hover/img:scale-[1.01]"
                                loading="lazy">

                            {{-- Overlay Info --}}
                            <div
                                class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/70 to-transparent p-6 translate-y-full group-hover/img:translate-y-0 transition-transform duration-300">
                                <p class="text-white text-sm font-medium flex items-center gap-2">
                                    <i class="fas fa-search-plus"></i> Klik untuk memperbesar struktur organisasi
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </main>

    {{-- Modal Full View --}}
    <div id="imageModal"
        class="fixed inset-0 z-[9999] hidden bg-black/95 backdrop-blur-md flex-col items-center justify-center p-4 transition-all duration-300"
        role="dialog" aria-modal="true" onclick="closeFullView()">

        <button class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors" aria-label="Close modal">
            <i class="fas fa-times-circle text-4xl"></i>
        </button>

        <div class="relative w-full max-w-6xl" onclick="event.stopPropagation()">
            <img id="modalImage" src="" alt="Full Structure"
                class="rounded-lg shadow-2xl max-h-[80vh] w-auto mx-auto object-contain animate__animated animate__zoomIn animate__faster">

            <div class="mt-8 flex justify-center">
                <a id="downloadLink" href="" download
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl text-sm font-bold flex items-center gap-3 shadow-xl transition-all hover:-translate-y-1">
                    <i class="fas fa-download"></i> Simpan Gambar
                </a>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        @keyframes blob {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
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

        .cursor-zoom-in {
            cursor: zoom-in;
        }

        /* Smooth transition for modal */
        #imageModal {
            opacity: 0;
            pointer-events: none;
        }

        #imageModal.flex {
            opacity: 1;
            pointer-events: auto;
        }
    </style>
@endpush

@push('scripts')
    <script>
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        const sourceImg = document.getElementById('orgStructureImage');
        const downloadLink = document.getElementById('downloadLink');

        const openFullView = () => {
            modalImg.src = sourceImg.src;
            downloadLink.href = sourceImg.src;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        };

        const closeFullView = () => {
            modal.classList.replace('flex', 'hidden');
            document.body.style.overflow = 'auto';
        };

        // Global listeners for better UX
        document.addEventListener('keydown', (e) => {
            if (e.key === "Escape" && !modal.classList.contains('hidden')) closeFullView();
        });
    </script>
@endpush
