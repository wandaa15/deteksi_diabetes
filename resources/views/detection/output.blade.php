@extends('layouts.app')

@section('title', 'Hasil Deteksi Risiko Diabetes')

@section('content')

@php

$riskClass = 'risk-card-rendah';
$icon = 'fa-shield-heart';

if($riwayat->hasil_prediksi == 'Risiko Sedang'){
$riskClass = 'risk-card-sedang';
$icon = 'fa-triangle-exclamation';
}

if($riwayat->hasil_prediksi == 'Risiko Tinggi'){
$riskClass = 'risk-card-tinggi';
$icon = 'fa-heart-circle-xmark';
}

@endphp

<div class="max-w-5xl mx-auto">

<div class="text-center mb-8">
    <h1 class="text-4xl font-extrabold hero-gradient-text">
        Hasil Analisis Risiko Diabetes
    </h1>

    <p class="text-slate-500 mt-2">
        Berikut hasil analisis berdasarkan data yang Anda masukkan.
    </p>
</div>

<!-- RESULT CARD -->

<div class="risk-output-card {{ $riskClass }}">

    <div class="relative z-10">

        <i class="fa-solid {{ $icon }} text-6xl mb-6"></i>

        <p class="text-lg opacity-90 mb-2">
            Tingkat Risiko
        </p>

        <h2 class="text-5xl font-extrabold mb-4">
            {{ $riwayat->hasil_prediksi }}
        </h2>

        <p class="text-lg opacity-90">
            Probabilitas Dominan:
            {{ number_format($riwayat->probabilitas * 100, 2) }}%
        </p>

    </div>

</div>

<!-- PROBABILITY -->

<div class="card-custom p-8 mb-8">

    <h3 class="text-2xl font-bold mb-6">
        Probabilitas Prediksi
    </h3>

    <div>

        <div class="prob-label">
            <span>Non-Diabetes</span>
            <span>{{ number_format($probabilities['Non-Diabetes'] * 100, 2) }}%</span>
        </div>

        <div class="prob-track">
            <div class="prob-fill prob-fill-low"
                 style="width: {{ $probabilities['Non-Diabetes'] * 100 }}%">
            </div>
        </div>

        <div class="prob-label">
            <span>Pre-Diabetes</span>
            <span>{{ number_format($probabilities['Pre-Diabetes'] * 100, 2) }}%</span>
        </div>

        <div class="prob-track">
            <div class="prob-fill prob-fill-medium"
                 style="width: {{ $probabilities['Pre-Diabetes'] * 100 }}%">
            </div>
        </div>

        <div class="prob-label">
            <span>Diabetes</span>
            <span>{{ number_format($probabilities['Diabetes'] * 100, 2) }}%</span>
        </div>

        <div class="prob-track">
            <div class="prob-fill prob-fill-high"
                 style="width: {{ $probabilities['Diabetes'] * 100 }}%">
            </div>
        </div>

    </div>

</div>

<!-- DETAIL DATA -->

<div class="grid lg:grid-cols-2 gap-6 mb-8">

    <div class="card-custom p-6">

        <h3 class="text-xl font-bold mb-5">
            Data Kesehatan
        </h3>

        <div class="space-y-3">

            <div class="flex justify-between">
                <span>Usia</span>
                <span class="font-semibold">
                    {{ $riwayat->age }} Tahun
                </span>
            </div>

            <div class="flex justify-between">
                <span>BMI</span>
                <span class="font-semibold">
                    {{ number_format($riwayat->bmi,2) }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Kesehatan Umum</span>
                <span class="font-semibold">
                    {{ $riwayat->genhlth }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Hari Fisik Buruk</span>
                <span class="font-semibold">
                    {{ $riwayat->physhlth }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Hari Mental Buruk</span>
                <span class="font-semibold">
                    {{ $riwayat->menthlth }}
                </span>
            </div>

        </div>

    </div>

    <div class="card-custom p-6">

        <h3 class="text-xl font-bold mb-5">
            Faktor Risiko
        </h3>

        <div class="space-y-3">

            <div class="flex justify-between">
                <span>Tekanan Darah Tinggi</span>
                <span class="font-semibold">
                    {{ $riwayat->highbp ? 'Ya' : 'Tidak' }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Kolesterol Tinggi</span>
                <span class="font-semibold">
                    {{ $riwayat->highchol ? 'Ya' : 'Tidak' }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Merokok</span>
                <span class="font-semibold">
                    {{ $riwayat->smoker ? 'Ya' : 'Tidak' }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Stroke</span>
                <span class="font-semibold">
                    {{ $riwayat->stroke ? 'Ya' : 'Tidak' }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Penyakit Jantung</span>
                <span class="font-semibold">
                    {{ $riwayat->heartdiseaseorattack ? 'Ya' : 'Tidak' }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Jumlah Faktor Risiko</span>
                <span class="font-bold text-rose-600">
                    {{ $riwayat->risk_factor_count }}
                </span>
            </div>

        </div>

    </div>

</div>

<!-- REKOMENDASI -->

<div class="card-custom p-8 mb-8">

    <h3 class="text-2xl font-bold mb-4">
        Rekomendasi
    </h3>

    @if($riwayat->hasil_prediksi == 'Risiko Rendah')

        <p class="text-slate-600">
            Pertahankan pola hidup sehat, konsumsi makanan bergizi,
            olahraga teratur, dan lakukan pemeriksaan kesehatan secara berkala.
        </p>

    @elseif($riwayat->hasil_prediksi == 'Risiko Sedang')

        <p class="text-slate-600">
            Disarankan mulai memperbaiki pola makan, meningkatkan aktivitas fisik,
            serta melakukan pemeriksaan gula darah secara rutin.
        </p>

    @else

        <p class="text-slate-600">
            Disarankan segera berkonsultasi dengan tenaga kesehatan
            untuk pemeriksaan lebih lanjut dan mendapatkan penanganan yang sesuai.
        </p>

    @endif

</div>

<!-- ACTION -->

<div class="flex flex-wrap gap-4 justify-center">

    <a href="{{ route('deteksi.form') }}"
       class="btn-rose-custom">

        <i class="fa-solid fa-rotate"></i>
        Deteksi Lagi

    </a>

    <a href="{{ route('deteksi.riwayat') }}"
       class="btn-outline-rose">

        <i class="fa-solid fa-clock-rotate-left"></i>
        Lihat Riwayat

    </a>

</div>

</div>

@endsection
