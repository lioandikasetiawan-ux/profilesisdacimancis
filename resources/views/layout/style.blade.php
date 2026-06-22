<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BBWS Cimanuk Cisanggarung</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-pupr.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'bbws-blue': '#001b6e',
                        'bbws-yellow': '#f0ad4e',
                    },
                    animation: {
                        'blob': 'blob 7s infinite',
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        /* Tambahkan ini agar gradasi text-transparent bekerja di semua browser */
        .bg-clip-text {
            -webkit-background-clip: text;
            background-clip: text;
        }

        /* Perbaikan CSS Background Anda */
        .background-container {
            position: relative;
            min-height: 100vh;
            background-color: #ffffff;
            /* Warna dasar agar tidak putih polos */
        }

        .background-container::before {
            content: "";
            position: absolute;
            inset: 0;
            /* Lebih ringkas dari top:0, left:0, dsb */
            background-image: url('{{ asset('images/bg-web.png') }}');
            /* Gunakan asset() Laravel */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            opacity: 0.15;
            /* Sesuaikan agar tidak terlalu terang */
            z-index: -1;
        }

        /* Animasi tambahan yang belum ada di kodingan Anda */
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
    </style>
</head>

<body class="antialiased text-slate-900">
    <div class="background-container">
        @include('layout.navbar')

        <main>
            @yield('profile-content')
        </main>

        <footer class="bg-slate-900 text-slate-300 py-10 mt-20">
            @include('layout.footer')
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons(); // Inisialisasi icon lucide
    </script>
    @stack('scripts')
</body>

</html>
