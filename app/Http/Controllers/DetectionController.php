<?php

namespace App\Http\Controllers;

use App\Models\RiwayatDeteksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class DetectionController extends Controller
{
    /**
     * Show welcome page.
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Show detection form.
     */
    public function showForm()
    {
        return view('detection.form');
    }

    /**
     * Run prediction and save record.
     */
    public function process(Request $request)
    {
        $request->validate([
            'age' => 'required|integer|min:18|max:120',
            'tinggi_badan' => 'required|numeric|min:100|max:250',
            'berat_badan' => 'required|numeric|min:20|max:300',
            'income' => 'required|integer|between:1,8',
            'education' => 'required|integer|between:1,6',
            'genhlth' => 'required|integer|between:1,5',
            'menthlth' => 'required|integer|between:0,30',
            'physhlth' => 'required|integer|between:0,30',
            'sex' => 'required|in:0,1',
            'fruits' => 'required|in:0,1',
            'veggies' => 'required|in:0,1',
            'highbp' => 'required|in:0,1',
            'highchol' => 'required|in:0,1',
            'smoker' => 'required|in:0,1',
            'stroke' => 'required|in:0,1',
            'heartdiseaseorattack' => 'required|in:0,1',
            'physactivity' => 'required|in:0,1',
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'integer' => 'Input harus berupa angka.',
            'numeric' => 'Input harus berupa angka desimal/bulat.',
            'between' => 'Nilai harus di antara :min dan :max.',
            'min' => 'Nilai minimal adalah :min.',
            'max' => 'Nilai maksimal adalah :max.',
        ]);

        // Calculate BMI: berat (kg) / (tinggi (m) ^ 2)
        $tinggiMeter = $request->tinggi_badan / 100;
        $bmi = $request->berat_badan / ($tinggiMeter * $tinggiMeter);
        $bmi = round($bmi, 2);

        $features = [
            'Age' => (int) $request->age,
            'BMI' => $bmi,
            'Income' => (int) $request->income,
            'Education' => (int) $request->education,
            'GenHlth' => (int) $request->genhlth,
            'MentHlth' => (int) $request->menthlth,
            'PhysHlth' => (int) $request->physhlth,
            'Sex' => (int) $request->sex,
            'Fruits' => (int) $request->fruits,
            'Veggies' => (int) $request->veggies,
            'HighBP' => (int) $request->highbp,
            'HighChol' => (int) $request->highchol,
            'Smoker' => (int) $request->smoker,
            'Stroke' => (int) $request->stroke,
            'HeartDiseaseorAttack' => (int) $request->heartdiseaseorattack,
            'PhysActivity' => (int) $request->physactivity,
        ];

        // Call the Flask ML microservice
        $mlUrl = env('ML_SERVICE_URL', 'http://ml-service:5000');

        try {
            $response = Http::timeout(60)->post("{$mlUrl}/predict", $features);
            $output = $response->json();
        } catch (\Exception $e) {
            return back()->withErrors(['ml_error' => 'Model service tidak tersedia: ' . $e->getMessage()])->withInput();
        }

        if ($output && isset($output['success']) && $output['success']) {
            $engineered = $output['features_used'];

            // Save to DB (Matches deteksi_diabetes.sql schema exactly)
            $riwayat = RiwayatDeteksi::create([
                'user_id' => Auth::id(),
                'age' => $request->age,
                'bmi' => $bmi,
                'income' => $request->income,
                'education' => $request->education,
                'genhlth' => $request->genhlth,
                'menthlth' => $request->menthlth,
                'physhlth' => $request->physhlth,
                'highbp' => $request->highbp,
                'highchol' => $request->highchol,
                'smoker' => $request->smoker,
                'stroke' => $request->stroke,
                'heartdiseaseorattack' => $request->heartdiseaseorattack,
                'physactivity' => $request->physactivity,
                'fruits' => $request->fruits,
                'veggies' => $request->veggies,
                'sex' => $request->sex,
                'bmi_category' => $output['features_used']['BMI_Category'],
                'risk_factor_count' =>
                    $output['features_used']['RiskFactorCount'],
                'bmi_physactivity' =>
                    $output['features_used']['BMI_PhysActivity'],
                'hasil_prediksi' =>
                    $output['hasil_prediksi'],
                'probabilitas' => max($output['probabilities']),
                'prob_non_diabetes' =>
                    $output['probabilities']['Non-Diabetes'],
                'prob_pre_diabetes' =>
                    $output['probabilities']['Pre-Diabetes'],
                'prob_diabetes' =>
                    $output['probabilities']['Diabetes'],
            ]);
            // Flash probabilities to session so we can render them on the output page immediately
            session()->flash('probabilities', $output['probabilities']);

            return redirect()
                ->route('deteksi.hasil', $riwayat->id)
                ->with('success', 'Deteksi risiko diabetes berhasil dianalisis.');
        } else {
            $errorMsg = $output ? ($output['error'] ?? 'Terjadi kesalahan sistem model') : 'Gagal mengeksekusi model python';
            return back()->withErrors(['ml_error' => $errorMsg])->withInput();
        }
    }

    /**
     * Display the results of a specific detection.
     */
    public function showResult($id)
    {
        $riwayat = RiwayatDeteksi::findOrFail($id);

        if ($riwayat->user_id !== Auth::id()) {
            abort(403);
        }

        $probabilities = [
            'Non-Diabetes' =>
                $riwayat->prob_non_diabetes,
            'Pre-Diabetes' =>
                $riwayat->prob_pre_diabetes,
            'Diabetes' =>
                $riwayat->prob_diabetes,
        ];

        return view(
            'detection.output',
            compact('riwayat', 'probabilities')
        );
    }

    /**
     * Display detection history.
     */
    public function history()
    {
        $riwayat = RiwayatDeteksi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('detection.history', compact('riwayat'));
    }
}
