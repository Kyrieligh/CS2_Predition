# app.py
from flask import Flask, request, jsonify
import joblib
import pandas as pd

app = Flask(__name__)

# Load model yang sudah di-training
model = joblib.load('cs2_skin_price_predictor.pkl')

@app.route('/api/predict', methods=['POST'])
def predict():
    try:
        # Menerima request JSON dari Laravel
        data = request.json
        
        # Ubah JSON menjadi Pandas DataFrame
        # Pastikan nama kolom sama persis dengan saat training!
        df = pd.DataFrame([data])
        
        # Lakukan prediksi
        prediction = model.predict(df)[0]
        
        return jsonify({
            'status': 'success',
            'predicted_price': round(prediction, 2)
        })
    except Exception as e:
        return jsonify({
            'status': 'error',
            'message': str(e)
        }), 400

if __name__ == '__main__':
    # Jalankan server API di port 5000
    app.run(port=5000, debug=True)