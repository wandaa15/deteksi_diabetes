@extends('layouts.app')

@section('title', 'Deteksi Risiko Diabetes')

@section('content')

<div class="max-w-5xl mx-auto">

<div class="text-center mb-8">
    <h1 class="text-3xl sm:text-4xl font-extrabold hero-gradient-text">
        Deteksi Risiko Diabetes
    </h1>
    <p class="text-slate-500 mt-3 text-sm sm:text-base">
        Lengkapi seluruh informasi berikut untuk melakukan analisis risiko diabetes.
    </p>
</div>

<form action="{{ route('deteksi.proses') }}" method="POST" id="wizardForm">
    @csrf

    <!-- Stepper -->
    <div class="card-custom p-4 sm:p-8 mb-6">
        <div class="stepper-container">
            <div class="stepper-line"></div>
            <div class="stepper-line-progress" id="progressLine"></div>

            <div class="step-item active">
                <div class="step-circle">1</div>
                <div class="step-label-text">Data Pribadi</div>
            </div>
            <div class="step-item">
                <div class="step-circle">2</div>
                <div class="step-label-text">Kesehatan</div>
            </div>
            <div class="step-item">
                <div class="step-circle">3</div>
                <div class="step-label-text">Riwayat</div>
            </div>
            <div class="step-item">
                <div class="step-circle">4</div>
                <div class="step-label-text">Gaya Hidup</div>
            </div>
        </div>
    </div>

    <!-- STEP 1 -->
    <div class="card-custom p-4 sm:p-8 form-step-panel active">
        <h2 class="text-xl sm:text-2xl font-bold mb-6">Data Pribadi</h2>
        <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
            <div>
                <label class="form-label-custom">Usia</label>
                <input type="number" name="age" min="18" max="120" class="form-input-custom" required>
            </div>
            <div>
                <label class="form-label-custom">Jenis Kelamin</label>
                <select name="sex" class="form-input-custom" required>
                    <option value="">Pilih</option>
                    <option value="1">Laki-laki</option>
                    <option value="0">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="form-label-custom">Pendidikan</label>
                <select name="education" class="form-input-custom" required>
                    <option value="1">Tidak Sekolah</option>
                    <option value="2">SD</option>
                    <option value="3">SMP</option>
                    <option value="4">SMA</option>
                    <option value="5">Diploma</option>
                    <option value="6">Sarjana</option>
                </select>
            </div>
            <div>
                <label class="form-label-custom">Pendapatan</label>
                <select name="income" class="form-input-custom" required>
                    <option value="1">Sangat Rendah</option>
                    <option value="2">Rendah</option>
                    <option value="3">Menengah Rendah</option>
                    <option value="4">Menengah</option>
                    <option value="5">Menengah Atas</option>
                    <option value="6">Tinggi</option>
                    <option value="7">Sangat Tinggi</option>
                    <option value="8">Mapan</option>
                </select>
            </div>
        </div>
    </div>

    <!-- STEP 2 -->
    <div class="card-custom p-4 sm:p-8 form-step-panel">
        <h2 class="text-xl sm:text-2xl font-bold mb-6">Kondisi Kesehatan</h2>
        <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
            <div>
                <label class="form-label-custom">Tinggi Badan (cm)</label>
                <input type="number" name="tinggi_badan" class="form-input-custom" required>
            </div>
            <div>
                <label class="form-label-custom">Berat Badan (kg)</label>
                <input type="number" name="berat_badan" class="form-input-custom" required>
            </div>
            <div>
                <label class="form-label-custom">Kesehatan Umum</label>
                <select name="genhlth" class="form-input-custom" required>
                    <option value="1">Sangat Baik</option>
                    <option value="2">Baik</option>
                    <option value="3">Cukup</option>
                    <option value="4">Kurang Baik</option>
                    <option value="5">Buruk</option>
                </select>
            </div>
            <div>
                <label class="form-label-custom">Jumlah Hari Kondisi Fisik Buruk (0–30)</label>
                <input type="number" name="physhlth" min="0" max="30" class="form-input-custom" required>
            </div>
            <div>
                <label class="form-label-custom">Jumlah Hari Kondisi Mental Buruk (0–30)</label>
                <input type="number" name="menthlth" min="0" max="30" class="form-input-custom" required>
            </div>
        </div>
    </div>

    <!-- STEP 3 -->
    <div class="card-custom p-4 sm:p-8 form-step-panel">
        <h2 class="text-xl sm:text-2xl font-bold mb-6">Riwayat Penyakit</h2>
        <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
            <div>
                <label class="form-label-custom">Tekanan Darah Tinggi</label>
                <select name="highbp" class="form-input-custom">
                    <option value="0">Tidak</option>
                    <option value="1">Ya</option>
                </select>
            </div>
            <div>
                <label class="form-label-custom">Kolesterol Tinggi</label>
                <select name="highchol" class="form-input-custom">
                    <option value="0">Tidak</option>
                    <option value="1">Ya</option>
                </select>
            </div>
            <div>
                <label class="form-label-custom">Pernah Stroke</label>
                <select name="stroke" class="form-input-custom">
                    <option value="0">Tidak</option>
                    <option value="1">Ya</option>
                </select>
            </div>
            <div>
                <label class="form-label-custom">Penyakit Jantung / Serangan Jantung</label>
                <select name="heartdiseaseorattack" class="form-input-custom">
                    <option value="0">Tidak</option>
                    <option value="1">Ya</option>
                </select>
            </div>
        </div>
    </div>

    <!-- STEP 4 -->
    <div class="card-custom p-4 sm:p-8 form-step-panel">
        <h2 class="text-xl sm:text-2xl font-bold mb-6">Gaya Hidup</h2>
        <div class="grid sm:grid-cols-2 gap-4 sm:gap-6">
            <div>
                <label class="form-label-custom">Merokok</label>
                <select name="smoker" class="form-input-custom">
                    <option value="0">Tidak</option>
                    <option value="1">Ya</option>
                </select>
            </div>
            <div>
                <label class="form-label-custom">Aktivitas Fisik</label>
                <select name="physactivity" class="form-input-custom">
                    <option value="1">Ya</option>
                    <option value="0">Tidak</option>
                </select>
            </div>
            <div>
                <label class="form-label-custom">Konsumsi Buah</label>
                <select name="fruits" class="form-input-custom">
                    <option value="1">Ya</option>
                    <option value="0">Tidak</option>
                </select>
            </div>
            <div>
                <label class="form-label-custom">Konsumsi Sayur</label>
                <select name="veggies" class="form-input-custom">
                    <option value="1">Ya</option>
                    <option value="0">Tidak</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="flex justify-between items-center mt-6 gap-3">
        <button type="button" id="prevBtn" class="btn-outline-rose" style="display:none">
            <i class="fa-solid fa-arrow-left"></i> Sebelumnya
        </button>
        <button type="button" id="nextBtn" class="btn-rose-custom ml-auto">
            Selanjutnya <i class="fa-solid fa-arrow-right"></i>
        </button>
        <button type="submit" id="submitBtn" class="btn-rose-custom ml-auto" style="display:none">
            <i class="fa-solid fa-stethoscope"></i> Analisis Risiko Diabetes
        </button>
    </div>

</form>

</div>

<script>
const steps = document.querySelectorAll('.form-step-panel');
const indicators = document.querySelectorAll('.step-item');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const submitBtn = document.getElementById('submitBtn');
const progressLine = document.getElementById('progressLine');
const totalSteps = steps.length;

let currentStep = 0;

function updateWizard() {
    steps.forEach(s => s.classList.remove('active'));
    indicators.forEach(item => item.classList.remove('active', 'completed'));

    steps[currentStep].classList.add('active');
    indicators.forEach((item, i) => {
        if (i < currentStep) item.classList.add('completed');
        if (i === currentStep) item.classList.add('active');
    });

    progressLine.style.width = (currentStep / (totalSteps - 1) * 100) + '%';

    // Use style.display to avoid Tailwind layer specificity issue with custom btn CSS
    prevBtn.style.display = currentStep === 0 ? 'none' : '';
    nextBtn.style.display = currentStep === totalSteps - 1 ? 'none' : '';
    submitBtn.style.display = currentStep === totalSteps - 1 ? '' : 'none';
}

nextBtn.addEventListener('click', () => {
    if (currentStep < totalSteps - 1) {
        currentStep++;
        updateWizard();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

prevBtn.addEventListener('click', () => {
    if (currentStep > 0) {
        currentStep--;
        updateWizard();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

updateWizard();
</script>

@endsection
