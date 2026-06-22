<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .swiper-button-next,
        .swiper-button-prev {
            color: white;
        }

        .swiper-pagination-bullet-active {
            background: #f0ad4e !important;
        }


        .navbar-transparent {
            background-color: transparent !important;
        }

        .navbar-scrolled {
            background-color: transparent !important;
            margin-top: 0.4rem !important;
        }

        .navbar-text-white .nav-link,
        .navbar-text-white .nav-logo-text h1,
        .navbar-text-white .nav-logo-text p,
        .navbar-text-white .nav-logo-text {
            color: white !important;
        }

        .navbar-text-dark .nav-link,
        .navbar-text-dark .nav-logo-text h1,
        .navbar-text-dark .nav-logo-text p,
        .navbar-text-dark .nav-logo-text {
            color: #001b6e !important;
        }


        .nav-container-transparent {
            background-color: rgba(255, 255, 255, 0.1) !important;

            border: px solid rgba(255, 255, 255, 0.2) !important;
        }

        .nav-container-solid {
            background-color: rgba(255, 255, 255, 0.95) !important;

            border: 1px solid rgba(0, 0, 0, 0.1) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .background-container {
            position: relative;
            z-index: 0;
        }

        .background-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            background-image: url('../images/bg-web.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;


            opacity: 0.2;


            z-index: -1;
        }

        @keyframes float-whatsapp {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            30% {
                transform: translateY(-8px) rotate(2deg);
            }

            60% {
                transform: translateY(-4px) rotate(-1deg);
            }
        }

        @keyframes ping-slow {
            0% {
                transform: scale(1);
                opacity: 0.8;
            }

            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        @keyframes gradient-border {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 200% 50%;
            }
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

        .animate-float-whatsapp {
            animation: float-whatsapp 3s ease-in-out infinite;
        }

        .animate-ping-slow {
            animation: ping-slow 2s ease-out infinite;
        }

        .animate-gradient-border {
            animation: gradient-border 2s linear infinite;
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.5s ease-out forwards;
        }

        .ease-out-expo {
            transition-timing-function: cubic-bezier(0.19, 1, 0.22, 1);
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .animate-float-whatsapp {
                animation: float-whatsapp 4s ease-in-out infinite;
            }
        }
    </style>
</head>

<body>
    <div class="background-container min-h-screen">
        @include('layout.navbarsub')
        @yield('profile-content')
        @stack('scripts')
    </div>

</body>

</html>
