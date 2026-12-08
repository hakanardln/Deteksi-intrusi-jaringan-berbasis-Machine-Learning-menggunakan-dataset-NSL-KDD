"""
ml-service/app.py
=================
Microservice Python (Flask) untuk inferensi Machine Learning Deteksi Intrusi (NSL-KDD).
Berjalan di container terpisah dan diakses oleh Laravel melalui REST API.
"""

import os
import json
import traceback
from datetime import datetime
import numpy as np
import pandas as pd
import joblib
from flask import Flask, request, jsonify
from flask_cors import CORS

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_DIR = os.path.join(BASE_DIR, "models")
DATA_DIR = os.path.join(BASE_DIR, "data")

app = Flask(__name__)
CORS(app)
app.config['MAX_CONTENT_LENGTH'] = 50 * 1024 * 1024

KDD_COLUMNS = [
    'duration', 'protocol_type', 'service', 'flag', 'src_bytes', 'dst_bytes',
    'land', 'wrong_fragment', 'urgent', 'hot', 'num_failed_logins', 'logged_in',
    'num_compromised', 'root_shell', 'su_attempted', 'num_root',
    'num_file_creations', 'num_shells', 'num_access_files', 'num_outbound_cmds',
    'is_host_login', 'is_guest_login', 'count', 'srv_count', 'serror_rate',
    'srv_serror_rate', 'rerror_rate', 'srv_rerror_rate', 'same_srv_rate',
    'diff_srv_rate', 'srv_diff_host_rate', 'dst_host_count', 'dst_host_srv_count',
    'dst_host_same_srv_rate', 'dst_host_diff_srv_rate',
    'dst_host_same_src_port_rate', 'dst_host_srv_diff_host_rate',
    'dst_host_serror_rate', 'dst_host_srv_serror_rate', 'dst_host_rerror_rate',
    'dst_host_srv_rerror_rate'
]

pipeline = None
model_info = {}
eval_results = {}

def load_ml_assets():
    global pipeline, model_info, eval_results
    model_path = os.path.join(MODEL_DIR, 'rf_pipeline.pkl')
    info_path = os.path.join(MODEL_DIR, 'model_info.json')
    eval_path = os.path.join(MODEL_DIR, 'evaluation_results.json')

    if os.path.exists(model_path):
        try:
            pipeline = joblib.load(model_path)
            print("[ML-SERVICE] Pipeline loaded successfully.")
        except Exception as e:
            print(f"[ML-SERVICE] Failed to load pipeline: {e}")

    if os.path.exists(info_path):
        try:
            with open(info_path, 'r') as f:
                model_info = json.load(f)
        except Exception as e:
            print(f"[ML-SERVICE] Failed to load model info: {e}")

    if os.path.exists(eval_path):
        try:
            with open(eval_path, 'r') as f:
                eval_results = json.load(f)
        except Exception as e:
            print(f"[ML-SERVICE] Failed to load eval results: {e}")

load_ml_assets()

def classify_attack(prob, features):
    flag = str(features.get('flag', '')).upper()
    service = str(features.get('service', '')).lower()
    src_bytes = float(features.get('src_bytes', 0))
    count = float(features.get('count', 0))
    num_failed = float(features.get('num_failed_logins', 0))
    root_shell = float(features.get('root_shell', 0))
    num_compromised = float(features.get('num_compromised', 0))
    serror_rate = float(features.get('serror_rate', 0))
    rerror_rate = float(features.get('rerror_rate', 0))
    logged_in = float(features.get('logged_in', 0))
    dst_bytes = float(features.get('dst_bytes', 0))

    if flag in ['S0', 'S1', 'S2', 'S3'] and count > 50:
        return 'DoS', 'neptune / smurf / syn-flood', 'High'
    elif flag == 'S0' and serror_rate > 0.5:
        return 'DoS', 'neptune / syn-flood', 'High'
    elif src_bytes > 10000 and count > 100:
        return 'DoS', 'smurf / back', 'High'
    elif root_shell > 0 or num_compromised > 0:
        return 'U2R', 'buffer_overflow / rootkit', 'Critical'
    elif num_failed > 2 and service in ['telnet', 'ftp', 'ssh', 'pop_3', 'imap4']:
        return 'R2L', 'guess_passwd / brute_force', 'High'
    elif logged_in == 0 and service in ['telnet', 'ftp'] and dst_bytes > 500:
        return 'R2L', 'warezclient / phf', 'Medium'
    elif flag == 'REJ' and rerror_rate > 0.5:
        return 'Probe', 'satan / portscan', 'Medium'
    elif count > 100 and flag == 'REJ':
        return 'Probe', 'ipsweep / portsweep', 'Medium'
    elif prob > 0.9:
        return 'DoS', 'unknown high-conf attack', 'High'
    elif prob > 0.7:
        return 'Probe', 'suspicious activity', 'Medium'
    else:
        return 'Unknown', 'low-confidence detection', 'Low'

def run_prediction(features_dict, threshold=0.5):
    if pipeline is None:
        raise RuntimeError("Model pipeline belum dimuat di container!")

    feature_cols = model_info.get('feature_columns', KDD_COLUMNS)
    row = {}
    for col in feature_cols:
        if col.endswith('_log1p'):
            base_col = col.replace('_log1p', '')
            val = float(features_dict.get(base_col, 0))
            row[col] = np.log1p(val)
        else:
            row[col] = features_dict.get(col, 0)

    df_input = pd.DataFrame([row])
    cat_cols = model_info.get('cat_columns', ['protocol_type', 'service', 'flag'])
    num_cols = model_info.get('num_columns', [])

    for c in cat_cols:
        if c in df_input.columns:
            df_input[c] = df_input[c].astype(str)
    for c in num_cols:
        if c in df_input.columns:
            df_input[c] = pd.to_numeric(df_input[c], errors='coerce').fillna(0)

    prob = pipeline.predict_proba(df_input)[0]
    attack_prob = float(prob[1]) if len(prob) > 1 else float(prob[0])
    is_attack = attack_prob >= float(threshold)

    if is_attack:
        category, specific, severity = classify_attack(attack_prob, features_dict)
    else:
        category, specific, severity = 'Normal', '-', 'None'

    top_factors = []
    if is_attack:
        if str(features_dict.get('flag', '')).upper() in ['S0', 'S1', 'S2', 'REJ', 'RSTO']:
            top_factors.append(f"TCP Flag mencurigakan ({features_dict.get('flag', 'N/A')})")
        if float(features_dict.get('count', 0)) > 50:
            top_factors.append(f"Lonjakan koneksi count ({features_dict.get('count', 0)})")
        if float(features_dict.get('serror_rate', 0)) > 0.5:
            top_factors.append(f"SYN error rate tinggi ({features_dict.get('serror_rate', 0)})")
        if float(features_dict.get('num_failed_logins', 0)) > 0:
            top_factors.append(f"Login gagal ({features_dict.get('num_failed_logins', 0)}x)")
        if float(features_dict.get('root_shell', 0)) > 0:
            top_factors.append("Aktivitas root_shell terdeteksi")
        if not top_factors:
            top_factors.append(f"Probabilitas serangan tinggi ({attack_prob:.2%})")

    return {
        'prediction': 'Attack' if is_attack else 'Normal',
        'is_attack': bool(is_attack),
        'attack_probability': round(attack_prob, 4),
        'normal_probability': round(1 - attack_prob, 4),
        'threshold': float(threshold),
        'category': category,
        'specific_type': specific,
        'severity': severity,
        'top_factors': top_factors,
        'timestamp': datetime.now().strftime('%Y-%m-%d %H:%M:%S'),
        'features': {k: features_dict.get(k) for k in KDD_COLUMNS[:10]}
    }

@app.route('/health', methods=['GET'])
def health():
    return jsonify({
        'status': 'healthy',
        'model_loaded': pipeline is not None,
        'model_name': model_info.get('model_name', 'RandomForest_NSL_KDD'),
        'algorithm': model_info.get('algorithm', 'Random Forest'),
        'n_features': model_info.get('n_features', 41)
    })

@app.route('/api/model-info', methods=['GET'])
def get_model_info():
    return jsonify(model_info)

@app.route('/api/evaluation', methods=['GET'])
def get_evaluation():
    return jsonify(eval_results)

@app.route('/api/predict', methods=['POST'])
def predict():
    data = request.get_json(silent=True) or {}
    features = data.get('features', data)
    threshold = float(data.get('threshold', 0.5))
    try:
        res = run_prediction(features, threshold=threshold)
        return jsonify(res)
    except Exception as e:
        traceback.print_exc()
        return jsonify({'error': str(e)}), 500

@app.route('/api/predict-batch', methods=['POST'])
def predict_batch():
    threshold = float(request.form.get('threshold', 0.5))
    records = []

    if 'file' in request.files:
        f = request.files['file']
        if not f.filename.endswith('.csv'):
            return jsonify({'error': 'Format file harus .csv'}), 400
        df = pd.read_csv(f)
        records = df.to_dict(orient='records')
    else:
        body = request.get_json(silent=True) or {}
        records = body.get('records', [])
        threshold = float(body.get('threshold', threshold))

    if not records:
        return jsonify({'error': 'Tidak ada data untuk dianalisis'}), 400

    results = []
    attacks_count = 0
    normals_count = 0

    for idx, row in enumerate(records):
        try:
            pred = run_prediction(row, threshold=threshold)
            pred['row_index'] = idx
            results.append(pred)
            if pred['is_attack']:
                attacks_count += 1
            else:
                normals_count += 1
        except Exception as e:
            results.append({'row_index': idx, 'error': str(e)})

    return jsonify({
        'total': len(records),
        'attacks': attacks_count,
        'normals': normals_count,
        'results': results
    })

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5001)

