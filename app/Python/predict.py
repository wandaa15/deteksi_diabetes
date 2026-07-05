import sys
import json
import joblib
import pandas as pd
import numpy as np
import os

def get_age_category(age):
    if age >= 80:
        return 13
    elif age >= 75:
        return 12
    elif age >= 70:
        return 11
    elif age >= 65:
        return 10
    elif age >= 60:
        return 9
    elif age >= 55:
        return 8
    elif age >= 50:
        return 7
    elif age >= 45:
        return 6
    elif age >= 40:
        return 5
    elif age >= 35:
        return 4
    elif age >= 30:
        return 3
    elif age >= 25:
        return 2
    else:
        return 1

def get_bmi_category_code(bmi):
    if bmi < 18.5:
        return 0  # Underweight
    elif bmi < 25.0:
        return 1  # Normal
    elif bmi < 30.0:
        return 2  # Overweight
    else:
        return 3  # Obese

def get_bmi_category_str(bmi):
    if bmi < 18.5:
        return 'Underweight'
    elif bmi < 25.0:
        return 'Normal'
    elif bmi < 30.0:
        return 'Overweight'
    else:
        return 'Obese'

def main():
    try:
        # Read JSON string from argument
        if len(sys.argv) < 2:
            print(json.dumps({"success": False, "error": "Missing input data"}))
            return
            
        raw_data = json.loads(sys.argv[1])
        
        # 1. Parse raw inputs
        age = int(raw_data.get('Age', 30))
        bmi = float(raw_data.get('BMI', 22.0))
        income = int(raw_data.get('Income', 5))
        education = int(raw_data.get('Education', 4))
        phys_hlth = int(raw_data.get('PhysHlth', 0))
        ment_hlth = int(raw_data.get('MentHlth', 0))
        gen_hlth = int(raw_data.get('GenHlth', 3))
        sex = int(raw_data.get('Sex', 0))
        fruits = int(raw_data.get('Fruits', 1))
        veggies = int(raw_data.get('Veggies', 1))
        high_bp = int(raw_data.get('HighBP', 0))
        smoker = int(raw_data.get('Smoker', 0))
        
        # Form inputs not directly in DB but needed for features
        high_chol = int(raw_data.get('HighChol', 0))
        stroke = int(raw_data.get('Stroke', 0))
        heart_disease = int(raw_data.get('HeartDiseaseorAttack', 0))
        phys_activity = int(raw_data.get('PhysActivity', 1))
        
        # 2. Feature engineering matching notebook training
        age_cat = get_age_category(age)
        bmi_cat_code = get_bmi_category_code(bmi)
        bmi_cat_str = get_bmi_category_str(bmi)
        
        risk_factor_count = high_bp + high_chol + smoker + stroke + heart_disease
        bmi_phys_activity = bmi * phys_activity
        
        # Assemble dictionary matching top_features order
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
            'BMI_Category': bmi_cat_code
        }
        
        # 3. Load model bundle
        # Use relative path since Laravel runs commands from workspace root
        BASE_DIR = os.path.dirname(
            os.path.dirname(
                os.path.dirname(os.path.abspath(__file__))
            )
        )

        model_path = os.path.join(
            BASE_DIR,
            'storage',
            'app',
            'rf_diabetes_model.pkl'
        )

        if not os.path.exists(model_path):
            print(json.dumps({
                "success": False,
                "error": f"Model file not found at {model_path}"
            }))
            return

        bundle = joblib.load(model_path)
        
        model = bundle['model']
        top_features = bundle['top_features']
        t1 = bundle['threshold_1']
        t2 = bundle['threshold_2']
        target_names = bundle['target_names']
        
        # Create DataFrame and sort columns in model expected order
        df = pd.DataFrame([features])
        df_model = df[top_features]
        
        # Predict probability
        proba = model.predict_proba(df_model)[0]
        p0, p1, p2 = proba
        
        # Threshold-based classification
        if p1 >= t1:
            pred = 1
        elif p2 >= t2:
            pred = 2
        else:
            pred = 0
            
        label = target_names[pred]
        
        # Map prediction to Indonesian text
        # pred = 0 (Non-Diabetes) -> Risiko Rendah
        # pred = 1 (Pre-Diabetes) -> Risiko Sedang
        # pred = 2 (Diabetes) -> Risiko Tinggi
        if pred == 0:
            hasil_prediksi = "Risiko Rendah"
        elif pred == 1:
            hasil_prediksi = "Risiko Sedang"
        else:
            hasil_prediksi = "Risiko Tinggi"
            
        response = {
            "success": True,
            "prediction": int(pred),
            "label": label,
            "hasil_prediksi": hasil_prediksi,
            "probabilities": {
                "Non-Diabetes": float(p0),
                "Pre-Diabetes": float(p1),
                "Diabetes": float(p2)
            },
            "features_used": {
                "BMI_Category": bmi_cat_str,
                "BMI_PhysActivity": float(bmi_phys_activity),
                "RiskFactorCount": int(risk_factor_count),
                "Age_Category": int(age_cat)
            }
        }
        
        print(json.dumps(response))
        
    except Exception as e:
        print(json.dumps({"success": False, "error": str(e)}))

if __name__ == '__main__':
    main()
