import threading
import os
import joblib
from flask import Flask, request, jsonify

app = Flask(__name__)

MODEL_PATH = os.environ.get('MODEL_PATH', '/app/model/rf_diabetes_model.pkl')

print(f"Loading model from {MODEL_PATH}...")
bundle = joblib.load(MODEL_PATH)
model = bundle['model']
top_features = bundle['top_features']
t1 = bundle['threshold_1']
t2 = bundle['threshold_2']
target_names = bundle['target_names']
print("Model loaded successfully.")

_semaphore = threading.Semaphore(1)


def _age_category(age):
    if age >= 80: return 13
    if age >= 75: return 12
    if age >= 70: return 11
    if age >= 65: return 10
    if age >= 60: return 9
    if age >= 55: return 8
    if age >= 50: return 7
    if age >= 45: return 6
    if age >= 40: return 5
    if age >= 35: return 4
    if age >= 30: return 3
    if age >= 25: return 2
    return 1


def _bmi_category_code(bmi):
    if bmi < 18.5: return 0
    if bmi < 25.0: return 1
    if bmi < 30.0: return 2
    return 3


def _bmi_category_str(bmi):
    if bmi < 18.5: return 'Underweight'
    if bmi < 25.0: return 'Normal'
    if bmi < 30.0: return 'Overweight'
    return 'Obese'


@app.route('/health')
def health():
    return jsonify({'status': 'ok'})


@app.route('/predict', methods=['POST'])
def predict():
    if not _semaphore.acquire(blocking=False):
        return jsonify({'success': False, 'error': 'Model sedang sibuk, coba lagi'}), 503

    try:
        import pandas as pd
        raw = request.get_json(force=True)

        age = int(raw.get('Age', 30))
        bmi = float(raw.get('BMI', 22.0))
        income = int(raw.get('Income', 5))
        education = int(raw.get('Education', 4))
        phys_hlth = int(raw.get('PhysHlth', 0))
        ment_hlth = int(raw.get('MentHlth', 0))
        gen_hlth = int(raw.get('GenHlth', 3))
        sex = int(raw.get('Sex', 0))
        fruits = int(raw.get('Fruits', 1))
        veggies = int(raw.get('Veggies', 1))
        high_bp = int(raw.get('HighBP', 0))
        high_chol = int(raw.get('HighChol', 0))
        smoker = int(raw.get('Smoker', 0))
        stroke = int(raw.get('Stroke', 0))
        heart_disease = int(raw.get('HeartDiseaseorAttack', 0))
        phys_activity = int(raw.get('PhysActivity', 1))

        age_cat = _age_category(age)
        bmi_cat_code = _bmi_category_code(bmi)
        bmi_cat_str = _bmi_category_str(bmi)
        risk_factor_count = high_bp + high_chol + smoker + stroke + heart_disease
        bmi_phys_activity = bmi * phys_activity

        features = {
            'Age': age_cat,
            'BMI': bmi,
            'Income': income,
            'PhysHlth': phys_hlth,
            'BMI_PhysActivity': bmi_phys_activity,
            'Education': education,
            'GenHlth': gen_hlth,
            'MentHlth': ment_hlth,
            'RiskFactorCount': risk_factor_count,
            'Fruits': fruits,
            'Sex': sex,
            'Veggies': veggies,
            'HighBP': high_bp,
            'Smoker': smoker,
            'BMI_Category': bmi_cat_code,
        }

        df = pd.DataFrame([features])[top_features]
        proba = model.predict_proba(df)[0]
        p0, p1, p2 = proba

        if p1 >= t1:
            pred = 1
        elif p2 >= t2:
            pred = 2
        else:
            pred = 0

        label = target_names[pred]
        hasil_map = {0: 'Risiko Rendah', 1: 'Risiko Sedang', 2: 'Risiko Tinggi'}

        return jsonify({
            'success': True,
            'prediction': int(pred),
            'label': label,
            'hasil_prediksi': hasil_map[pred],
            'probabilities': {
                'Non-Diabetes': float(p0),
                'Pre-Diabetes': float(p1),
                'Diabetes': float(p2),
            },
            'features_used': {
                'BMI_Category': bmi_cat_str,
                'BMI_PhysActivity': float(bmi_phys_activity),
                'RiskFactorCount': int(risk_factor_count),
                'Age_Category': int(age_cat),
            },
        })

    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 500

    finally:
        _semaphore.release()


if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)
