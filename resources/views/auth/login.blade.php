<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SISDA Cimancis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .bg-gradient-custom {
            background: linear-gradient(135deg, #001b6e 0%, #0045f2 100%);
        }
    </style>
</head>

<body class="bg-gradient-custom flex items-center justify-center min-h-screen p-4 overflow-hidden">
    <div class="absolute top-0 left-0 w-64 h-64 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl">
    </div>
    <div
        class="absolute bottom-0 right-0 w-96 h-96 bg-blue-400/20 rounded-full translate-x-1/4 translate-y-1/4 blur-3xl">
    </div>

    <div class="glass p-8 rounded-[2rem] shadow-2xl w-full max-w-md relative z-10 animate__animated animate__zoomIn">
        <div class="flex justify-center mb-6">
            <div class="bg-[#001b6e]/10 p-4 rounded-full">
                <i data-lucide="lock" class="w-8 h-8 text-[#001b6e]"></i>
            </div>
        </div>

        <h2 class="text-3xl font-extrabold text-[#001b6e] mb-2 text-center tracking-tight">Login Portal</h2>
        <p class="text-gray-500 text-center mb-8 text-sm">Silakan masuk untuk mengelola data</p>

        <form action="{{ route('login.post') }}" method="POST" id="loginForm" class="space-y-5">
            @csrf
            <div>
                <label
                    class="block text-[#001b6e] text-xs font-bold mb-1.5 ml-1 uppercase tracking-wider">Username</label>
                <div class="relative">
                    <input type="text" name="username" required
                        class="w-full pl-10 pr-4 py-3 bg-white/50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#001b6e]/20 focus:border-[#001b6e] transition-all"
                        placeholder="username">
                </div>
            </div>

            <div>
                <label
                    class="block text-[#001b6e] text-xs font-bold mb-1.5 ml-1 uppercase tracking-wider">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                        <i data-lucide="key-round" class="w-4 h-4"></i>
                    </span>
                    <input type="password" name="password" required
                        class="w-full pl-10 pr-4 py-3 bg-white/50 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#001b6e]/20 focus:border-[#001b6e] transition-all"
                        placeholder="********">
                </div>
            </div>

            <button type="submit" id="btnSubmit"
                class="w-full bg-[#001b6e] hover:bg-[#00124a] text-white font-bold py-3.5 rounded-2xl transition-all shadow-lg shadow-blue-900/20 active:scale-[0.98] flex items-center justify-center gap-2">
                <span>Masuk Sekarang</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col gap-3">
            <a href="/"
                class="text-center text-sm font-medium text-gray-500 hover:text-[#001b6e] transition flex items-center justify-center gap-2">
                <i data-lucide="home" class="w-4 h-4"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const loginForm = document.getElementById('loginForm');
        const btnSubmit = document.getElementById('btnSubmit');

        // Notifikasi Logout/Error (Ramping & Modern)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: 'rgba(255, 255, 255, 0.9)',
            customClass: {
                popup: 'rounded-full shadow-xl border border-white/50 backdrop-blur-md mt-4'
            }
        });

        // Tampilkan Error jika ada
        @if ($errors->any())
            Toast.fire({
                icon: 'error',
                title: '<span class="text-red-600 font-bold px-2">{{ $errors->first() }}</span>'
            });
        @endif

        // Tampilkan Sukses Logout jika ada
        @if (session('success'))
            Toast.fire({
                icon: 'success',
                iconColor: '#001b6e',
                title: '<span class="text-[#001b6e] font-bold px-2">{{ session('success') }}</span>'
            });
        @endif

        loginForm.addEventListener('submit', function() {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Memproses...</span>
            `;
            btnSubmit.classList.add('opacity-80', 'cursor-not-allowed');
        });
    </script>
</body>

</html>
