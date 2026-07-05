@extends('layouts.app')

@section('title', 'Riwayat Deteksi')

@section('content')

<div class="max-w-6xl mx-auto">

    <div class="text-center mb-8">

        <h1 class="text-4xl font-extrabold hero-gradient-text">
            Riwayat Deteksi Saya
        </h1>

        <p class="text-slate-500 mt-2">
            Seluruh hasil deteksi risiko diabetes yang pernah Anda lakukan.
        </p>

    </div>

    @if($riwayat->count() == 0)

        <div class="card-custom p-12 text-center">

            <i class="fa-solid fa-clock-rotate-left text-6xl text-rose-300 mb-6"></i>

            <h3 class="text-2xl font-bold text-slate-700 mb-3">
                Belum Ada Riwayat
            </h3>

            <p class="text-slate-500 mb-6">
                Anda belum pernah melakukan deteksi risiko diabetes.
            </p>

            <a href="{{ route('deteksi.form') }}"
               class="btn-rose-custom">

                <i class="fa-solid fa-stethoscope"></i>
                Mulai Deteksi

            </a>

        </div>

    @else

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($riwayat as $item)

                @php

                    $badgeClass = 'badge-risk-rendah';
                    $icon = 'fa-shield-heart';

                    if($item->hasil_prediksi == 'Risiko Sedang'){
                        $badgeClass = 'badge-risk-sedang';
                        $icon = 'fa-triangle-exclamation';
                    }

                    if($item->hasil_prediksi == 'Risiko Tinggi'){
                        $badgeClass = 'badge-risk-tinggi';
                        $icon = 'fa-heart-circle-xmark';
                    }

                @endphp

                <div class="card-custom p-6">

                    <div class="flex justify-between items-start mb-5">

                        <span class="badge-risk {{ $badgeClass }}">
                            <i class="fa-solid {{ $icon }}"></i>
                            {{ $item->hasil_prediksi }}
                        </span>

                        <span class="text-xs text-slate-500">
                            {{ $item->created_at->format('d M Y') }}
                        </span>

                    </div>

                    <div class="space-y-3 mb-5">

                        <div class="flex justify-between">
                            <span class="text-slate-500">
                                Usia
                            </span>

                            <span class="font-semibold">
                                {{ $item->age }} Tahun
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">
                                BMI
                            </span>

                            <span class="font-semibold">
                                {{ number_format($item->bmi,2) }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">
                                Faktor Risiko
                            </span>

                            <span class="font-semibold">
                                {{ $item->risk_factor_count }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">
                                Probabilitas
                            </span>

                            <span class="font-semibold text-rose-600">
                                {{ number_format($item->probabilitas * 100, 2) }}%
                            </span>
                        </div>

                    </div>

                    <a href="{{ route('deteksi.hasil', $item->id) }}"
                       class="btn-outline-rose w-full justify-center">

                        <i class="fa-solid fa-eye"></i>
                        Lihat Detail

                    </a>

                </div>

            @endforeach

        </div>

        <!-- Statistik Ringkas -->

        <div class="grid md:grid-cols-3 gap-6 mt-8">

            <div class="card-custom p-6 text-center">

                <h4 class="text-slate-500 text-sm mb-2">
                    Total Deteksi
                </h4>

                <p class="text-4xl font-extrabold text-rose-600">
                    {{ $riwayat->count() }}
                </p>

            </div>

            <div class="card-custom p-6 text-center">

                <h4 class="text-slate-500 text-sm mb-2">
                    Risiko Tinggi
                </h4>

                <p class="text-4xl font-extrabold text-red-500">
                    {{ $riwayat->where('hasil_prediksi','Risiko Tinggi')->count() }}
                </p>

            </div>

            <div class="card-custom p-6 text-center">

                <h4 class="text-slate-500 text-sm mb-2">
                    Risiko Rendah
                </h4>

                <p class="text-4xl font-extrabold text-emerald-500">
                    {{ $riwayat->where('hasil_prediksi','Risiko Rendah')->count() }}
                </p>

            </div>

        </div>

    @endif

</div>

@endsection