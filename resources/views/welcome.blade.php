@extends('layouts.app')

@section('title', 'Beranda - DiaCheck Deteksi Dini Diabetes')

@section('content')
<div class="max-w-6xl mx-auto py-6">
    <!-- Hero Section -->
    <div class="card-custom p-8 sm:p-12 mb-12 flex flex-col md:flex-row items-center gap-8 relative overflow-hidden">
        <div class="flex-1 text-center md:text-left z-10">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold text-rose-600 bg-rose-50 border border-rose-100 mb-4 animate-pulse">
                <i class="fa-solid fa-sparkles"></i> Deteksi Dini Risiko Diabetes
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight">
                Cek Potensi Risiko Diabetes Anda Secara <span class="hero-gradient-text">Cepat & Cerdas</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-600 mb-8 max-w-lg leading-relaxed">
                Diabetes sering kali berkembang tanpa gejala awal. Gunakan aplikasi skrining cerdas kami yang ditenagai oleh model Random Forest untuk menganalisis risiko Anda secara mandiri dalam waktu kurang dari 2 menit.
            </p>
            <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                @auth
                    <a href="{{ route('deteksi.form') }}" class="btn-rose-custom text-base py-3 px-8">
                        <i class="fa-solid fa-heart-pulse"></i> Mulai Deteksi Sekarang
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-rose-custom text-base py-3 px-8">
                        <i class="fa-solid fa-circle-arrow-right"></i> Daftar & Deteksi
                    </a>
                    <a href="{{ route('login') }}" class="btn-outline-rose text-base py-3 px-8">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk
                    </a>
                @endauth
            </div>
        </div>
        <div class="flex-1 flex justify-center items-center z-10">
            <!-- Icon illustration with animations -->
            <div class="w-48 h-48 sm:w-64 sm:h-64 bg-rose-50 rounded-full flex items-center justify-center border-4 border-rose-100/50 shadow-inner relative animate-bounce" style="animation-duration: 4s;">
                <i class="fa-solid fa-heart-pulse text-7xl sm:text-8xl text-rose-500"></i>
                <div class="absolute -top-2 -right-2 w-12 h-12 bg-white shadow rounded-full flex items-center justify-center text-rose-500 animate-spin" style="animation-duration: 10s;">
                    <i class="fa-solid fa-shield-halved text-xl"></i>
                </div>
                <div class="absolute -bottom-2 -left-2 w-14 h-14 bg-white shadow rounded-full flex items-center justify-center text-rose-500">
                    <i class="fa-solid fa-chart-line text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Educational section -->
    <div class="text-center mb-12">
        <h2 class="text-2xl sm:text-3xl font-extrabold mb-2">Mengapa Deteksi Dini itu Penting?</h2>
        <p class="text-slate-500 max-w-xl mx-auto text-sm sm:text-base">
            Mengenali faktor risiko sejak awal memungkinkan Anda melakukan langkah pencegahan aktif (preventif) sebelum diabetes berkembang.
        </p>
    </div>

    <!-- Feature Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <div class="feature-card">
            <div class="feature-icon-wrapper">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>
            <h3 class="font-bold text-lg mb-2 text-slate-800">Indeks Massa Tubuh (BMI)</h3>
            <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">
                Kelebihan berat badan meningkatkan risiko resistensi insulin yang merupakan pemicu utama diabetes tipe 2.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon-wrapper">
                <i class="fa-solid fa-gauge-high"></i>
            </div>
            <h3 class="font-bold text-lg mb-2 text-slate-800">Tekanan Darah Tinggi</h3>
            <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">
                Tekanan darah tinggi merusak sistem sirkulasi darah dan sering kali dikaitkan erat dengan kecenderungan diabetes.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon-wrapper">
                <i class="fa-solid fa-carrot"></i>
            </div>
            <h3 class="font-bold text-lg mb-2 text-slate-800">Pola Makan & Gaya Hidup</h3>
            <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">
                Kebiasaan merokok, kurang olahraga, dan rendahnya asupan buah atau sayur berperan signifikan menumpuk risiko kesehatan.
            </p>
        </div>
    </div>

    <!-- How it works card -->
    <div class="card-custom p-8 sm:p-10 mb-12">
        <h3 class="text-xl sm:text-2xl font-extrabold mb-6 text-center">Bagaimana DiaCheck Bekerja?</h3>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 text-center">
            <div class="flex flex-col items-center">
                <div class="w-12 h-12 bg-rose-50 border border-rose-100 text-rose-600 rounded-full flex items-center justify-center font-bold text-lg mb-3 shadow-sm">1</div>
                <h4 class="font-bold text-sm mb-1">Daftar Akun</h4>
                <p class="text-xs text-slate-400">Buat akun untuk mengamankan data dan menyimpan riwayat deteksi Anda.</p>
            </div>
            <div class="flex flex-col items-center">
                <div class="w-12 h-12 bg-rose-50 border border-rose-100 text-rose-600 rounded-full flex items-center justify-center font-bold text-lg mb-3 shadow-sm">2</div>
                <h4 class="font-bold text-sm mb-1">Isi Form Informasi</h4>
                <p class="text-xs text-slate-400">Masukkan tinggi badan, berat badan, riwayat kesehatan, dan aktivitas fisik Anda.</p>
            </div>
            <div class="flex flex-col items-center">
                <div class="w-12 h-12 bg-rose-50 border border-rose-100 text-rose-600 rounded-full flex items-center justify-center font-bold text-lg mb-3 shadow-sm">3</div>
                <h4 class="font-bold text-sm mb-1">Analisis Random Forest</h4>
                <p class="text-xs text-slate-400">Model cerdas kami akan menganalisis data Anda untuk menentukan potensi risikonya.</p>
            </div>
            <div class="flex flex-col items-center">
                <div class="w-12 h-12 bg-rose-50 border border-rose-100 text-rose-600 rounded-full flex items-center justify-center font-bold text-lg mb-3 shadow-sm">4</div>
                <h4 class="font-bold text-sm mb-1">Hasil & Saran Medis</h4>
                <p class="text-xs text-slate-400">Dapatkan visualisasi probabilitas risiko dan rekomendasi pola hidup sehat yang sesuai.</p>
            </div>
        </div>
    </div>
</div>
@endsection
