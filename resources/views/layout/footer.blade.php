<!-- Footer Content -->
<div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-5 gap-8">
    <div class="md:col-span-2">
        <h4 class="text-white font-bold mb-4">BBWS Cimanuk Cisanggarung</h4>
        <p class="text-sm leading-relaxed">Jalan Pemuda No 40, Kel. Sunyaragi, Kec. Kesambi, Kota Cirebon 45132
        </p>



        <div class="rounded-lg overflow-hidden border border-slate-700 mt-4 h-40 md:h-56 relative w-full">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.3234204997307!2d108.53973967453821!3d-6.73033776580543!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1df5bbcd4d07%3A0x8479586ff854f2a9!2sWater%20River%20Central%20Region%20Cimanuk-Cisanggarung!5e0!3m2!1sen!2sid!4v1771571233515!5m2!1sen!2sid"
                class="absolute top-0 left-0 w-full h-full border-0" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
    <div>
        <h4 class="text-white font-bold mb-4">Layanan</h4>
        <ul class="space-y-2 text-sm">
            <li><a href="{{ route('user.layanan.prosedurpelayanan') }}"
                    class="hover:text-white transition-colors">Prosedur layanan</a></li>
            <li><a href="{{ route('user.layanan.daftarinformasi') }}" class="hover:text-white transition-colors">Daftar
                    Informasi Publik</a></li>
            <li><a href="{{ route('user.layanan.permohonaninformasi') }}"
                    class="hover:text-white transition-colors">Permohonan Informasi</a></li>
        </ul>
    </div>
    <div>
        <h4 class="text-white font-bold mb-4">Profil</h4>
        <ul class="space-y-2 text-sm">
            <li><a href="{{ route('guest.strukturorganisasi') }}" class="hover:text-white transition-colors">Struktur
                    Organisasi</a></li>
            <li><a href="{{ route('guest.visimisi') }}" class="hover:text-white transition-colors">Visi & Misi</a></li>
            <li><a href="{{ route('guest.petawilayahkerja') }}" class="hover:text-white transition-colors">Peta Wilayah
                    Kerja</a></li>
        </ul>
    </div>
    <div>
        <h4 class="text-white font-bold mb-4">Kontak & Sosial Media</h4>
        <ul class="space-y-2 text-sm">
            <li>Email : bbwscimancis@pu.go.id</li>
            <li>Telepon : (0231) 205875</li>
            <li>Fax : (0231) 205875</li>
        </ul>
        {{-- <div class="mt-4 flex space-x-4">
            <a href="#" class="text-slate-400 hover:text-white transition-colors" aria-label="Facebook">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                        clip-rule="evenodd" />
                </svg>
            </a>
            <a href="#" class="text-slate-400 hover:text-white transition-colors" aria-label="Twitter">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path
                        d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                </svg>
            </a>
            <a href="#" class="text-slate-400 hover:text-white transition-colors" aria-label="Instagram">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                        clip-rule="evenodd" />
                </svg>
            </a>
            <a href="#" class="text-slate-400 hover:text-white transition-colors" aria-label="YouTube">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M19.812 5.418c.861.23 1.538.907 1.768 1.768C21.998 8.746 22 12 22 12s0 3.255-.418 4.814a2.504 2.504 0 0 1-1.768 1.768c-1.56.419-7.814.419-7.814.419s-6.255 0-7.814-.419a2.505 2.505 0 0 1-1.768-1.768C2 15.255 2 12 2 12s0-3.255.417-4.814a2.507 2.507 0 0 1 1.768-1.768C5.744 5 11.998 5 11.998 5s6.255 0 7.814.418ZM15.194 12 10 15V9l5.194 3Z"
                        clip-rule="evenodd" />
                </svg>
            </a>
        </div> --}}
        <div class="mt-4 flex space-x-4">
            @forelse($socials as $social)
                @php
                    $platform = strtolower($social->platform);
                @endphp

                <a href="{{ $social->url }}" target="_blank"
                    class="text-slate-400 hover:text-white transition-all duration-300 transform hover:scale-110"
                    title="{{ $social->username }}" aria-label="{{ $platform }}">

                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        @if ($platform == 'facebook')
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.791-4.667 4.532-4.667 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        @elseif($platform == 'instagram')
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849s-.011 3.585-.069 4.85c-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07s-3.584-.012-4.849-.07c-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849s.012-3.584.07-4.849c.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.668-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                        @elseif($platform == 'youtube')
                            <path
                                d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                        @elseif($platform == 'x' || $platform == 'twitter')
                            <path
                                d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932L18.901 1.153zM17.61 20.644h2.039L6.486 3.24H4.298L17.61 20.644z" />
                        @elseif($platform == 'tiktok')
                            <path
                                d="M19.589 6.686a4.793 4.793 0 0 1-2.904-1.248 4.874 4.874 0 0 1-1.489-2.472 0.5 0.5 0 0 0-.481-.387h-3.235a0.5 0.5 0 0 0-.499.501c0 5.143-.002 10.286-.002 15.429 0 2.052-1.654 3.714-3.707 3.714-2.053 0-3.719-1.662-3.719-3.714 0-2.052 1.666-3.714 3.719-3.714.417 0 .822.069 1.205.204a0.5 0.5 0 0 0 .641-.357l.635-2.343a0.5 0.5 0 0 0-.256-.566 6.136 6.136 0 0 0-2.225-.424C3.26 11.334 0 14.595 0 18.618s3.26 7.284 7.284 7.284 7.284-3.26 7.284-7.284V8.167c1.37.986 3.03 1.583 4.832 1.621a0.5 0.5 0 0 0 .51-.498V6.186a0.5 0.5 0 0 0-.321-.468z"
                                transform="scale(0.85) translate(2, 2)" />
                        @elseif($platform == 'linkedin')
                            <path
                                d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24.002.774 23.2 0 22.225 0z" />
                        @else
                            <path
                                d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm0 22c-5.514 0-10-4.486-10-10S6.486 2 12 2s10 4.486 10 10-4.486 10-10 10z" />
                        @endif
                    </svg>
                </a>
            @empty
                <span class="text-xs text-slate-500 italic">Belum ada sosial media</span>
            @endforelse
        </div>
    </div>
</div>
<div class="border-t border-slate-800 mt-8 pt-6 text-sm text-center text-slate-500">
    &copy; 2026 BBWS Cimanuk Cisanggarung. All rights reserved.
</div>
