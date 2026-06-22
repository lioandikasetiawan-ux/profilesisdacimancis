<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard {{ Auth::user()->name ?? 'Admin' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-pupr.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <link href="https://unpkg.com/lucide@latest](https://unpkg.com/lucide@latest" rel="stylesheet" />
	

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="font-sans antialiased bg-gray-100">

    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">

        @include('layout.sidebaradmin')

        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-black/50 lg:hidden"
            @click="sidebarOpen = false">
        </div>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col lg:ml-64 min-h-screen">

            @include('layout.navbaradmin')

            <main class="flex-1 p-6">
                @yield('content')
            </main>

        </div>

    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        window.refreshIcons = function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            refreshIcons();

            @if (session('success'))
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    width: 'auto',

                    background: 'rgba(255, 255, 255, 0.6)',
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown animate__faster'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp animate__faster'
                    },
                    didOpen: (toast) => {
                        lucide.createIcons();
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });

                Toast.fire({
                    html: `
                        <div class="flex items-center gap-2 py-0.5 px-1">
                            <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i>
                            <span class="text-slate-800 text-sm whitespace-nowrap">
                                Selamat Datang, <span class="font-bold text-[#001b6e]">{{ Auth::user()->name ?? 'Admin' }}</span>!
                            </span>
                        </div>
                    `,
                    customClass: {

                        popup: 'rounded-full shadow-md border border-white/40 backdrop-blur-md mt-2'
                    }
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>

</html>
