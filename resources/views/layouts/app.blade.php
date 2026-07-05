<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Deteksi Risiko Diabetes')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-tr from-rose-50 to-rose-100 min-h-screen text-slate-800">
    <div class="main-layout min-h-screen flex flex-col justify-between">

        <!-- Navigation Header -->
        <nav class="navbar-custom shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="navbar-brand-custom">
                            <i class="fa-solid fa-heart-pulse text-rose-600 text-2xl"></i>
                            <span>DiaCheck</span>
                        </a>
                    </div>

                    <!-- Desktop Nav Links -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="{{ route('home') }}" class="nav-link-custom {{ Request::is('/') ? 'active' : '' }}">Beranda</a>
                        @auth
                            <a href="{{ route('deteksi.form') }}" class="nav-link-custom {{ Request::is('deteksi') ? 'active' : '' }}">Deteksi Diabetes</a>
                            <a href="{{ route('deteksi.riwayat') }}" class="nav-link-custom {{ Request::is('riwayat') ? 'active' : '' }}">Riwayat Saya</a>
                        @endauth
                    </div>

                    <!-- Auth Area + Hamburger -->
                    <div class="flex items-center gap-2">
                        @auth
                            <span class="hidden sm:inline font-semibold text-rose-600 bg-rose-50 px-3 py-1 rounded-full text-sm border border-rose-100">
                                <i class="fa-solid fa-user mr-1.5"></i>{{ Auth::user()->name }}
                            </span>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="btn-outline-rose flex items-center gap-1.5 text-sm py-1.5 px-3 sm:px-4">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <span class="hidden sm:inline">Keluar</span>
                                </button>
                            </form>
                            <!-- Hamburger (mobile only, auth users) -->
                            <button id="mobileMenuBtn" type="button" class="md:hidden p-2 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors" aria-label="Buka menu">
                                <i id="menuIcon" class="fa-solid fa-bars text-xl"></i>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="btn-outline-rose flex items-center gap-1.5 text-sm py-1.5 px-3 sm:px-4">
                                <i class="fa-solid fa-right-to-bracket"></i>
                                <span class="hidden xs:inline sm:inline">Masuk</span>
                            </a>
                            <a href="{{ route('register') }}" class="btn-rose-custom flex items-center gap-1.5 text-sm py-1.5 px-3 sm:px-4">
                                <i class="fa-solid fa-user-plus"></i>
                                <span class="hidden xs:inline sm:inline">Daftar</span>
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Mobile Menu Dropdown (auth users only) -->
                @auth
                <div id="mobileMenu" class="mobile-menu-panel hidden md:hidden border-t border-rose-100 py-3">
                    <a href="{{ route('home') }}" class="mobile-nav-link {{ Request::is('/') ? 'active' : '' }}">
                        <i class="fa-solid fa-house w-4 text-center"></i> Beranda
                    </a>
                    <a href="{{ route('deteksi.form') }}" class="mobile-nav-link {{ Request::is('deteksi') ? 'active' : '' }}">
                        <i class="fa-solid fa-stethoscope w-4 text-center"></i> Deteksi Diabetes
                    </a>
                    <a href="{{ route('deteksi.riwayat') }}" class="mobile-nav-link {{ Request::is('riwayat') ? 'active' : '' }}">
                        <i class="fa-solid fa-clock-rotate-left w-4 text-center"></i> Riwayat Saya
                    </a>
                </div>
                @endauth
            </div>
        </nav>

        <!-- Content Area -->
        <main class="content-wrapper flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">

            <!-- Success Banner -->
            @if (session('success'))
                <div id="flash-success" class="max-w-4xl mx-auto mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl flex-shrink-0"></i>
                    <p class="font-medium text-sm flex-1">{{ session('success') }}</p>
                    <button type="button" onclick="this.closest('#flash-success').remove()" class="flex-shrink-0 text-emerald-400 hover:text-emerald-600 transition-colors ml-auto">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="max-w-4xl mx-auto mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl shadow-sm">
                    <div class="flex items-center gap-3 mb-2">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500 text-xl"></i>
                        <h4 class="font-bold text-sm">Terjadi Kesalahan:</h4>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 pl-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-slate-900 text-slate-400 py-8 border-t border-slate-800 flex-shrink-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left sm:flex sm:justify-between sm:items-center">
                <div>
                    <h3 class="text-white font-bold text-lg flex items-center justify-center sm:justify-start gap-2 mb-2">
                        <i class="fa-solid fa-heart-pulse text-rose-500"></i>DiaCheck
                    </h3>
                    <p class="text-xs max-w-md">
                        Aplikasi deteksi dini risiko diabetes menggunakan algoritma machine learning Random Forest.
                        Hasil deteksi adalah informasi skrining awal dan bukan diagnosis medis klinis.
                    </p>
                </div>
                <div class="mt-6 sm:mt-0 text-xs">
                    <p>&copy; 2026 DiaCheck. Hak Cipta Dilindungi.</p>
                    <p class="mt-1 text-slate-500">Dibuat dengan rasa peduli kesehatan masyarakat.</p>
                </div>
            </div>
        </footer>
    </div>

    <script>
    // Auto-dismiss success notification after 4s
    const flashSuccess = document.getElementById('flash-success');
    if (flashSuccess) {
        setTimeout(() => {
            flashSuccess.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            flashSuccess.style.opacity = '0';
            flashSuccess.style.transform = 'translateY(-6px)';
            setTimeout(() => flashSuccess.remove(), 500);
        }, 4000);
    }

    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuIcon = document.getElementById('menuIcon');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isOpen = !mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden');
            menuIcon.className = isOpen ? 'fa-solid fa-bars text-xl' : 'fa-solid fa-xmark text-xl';
        });
    }
    </script>
</body>
</html>
