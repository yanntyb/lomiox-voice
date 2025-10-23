from flask import Flask, request, jsonify
from vosk import Model, KaldiRecognizer
import json
import wave
import os

app = Flask(__name__)

# Charger le modèle
model_path = os.path.join(os.path.dirname(__file__), "models/fr")
model = Model(model_path)

@app.route('/transcribe', methods=['POST'])
def transcribe():
    """
    Endpoint pour transcrire un fichier audio.
    Accepte un fichier audio WAV en multipart/form-data
    """
    try:
        if 'audio' not in request.files:
            return jsonify({'error': 'No audio file provided'}), 400
        
        audio_file = request.files['audio']
        
        # Lire le fichier audio
        wf = wave.open(audio_file, "rb")
        
        # Vérifier le format (accepter uniquement mono maintenant)
        if wf.getnchannels() != 1 or wf.getsampwidth() != 2 or wf.getframerate() not in [8000, 16000, 32000, 44100, 48000]:
            return jsonify({'error': 'Audio file must be WAV format mono PCM'}), 400
        
        # Créer le recognizer
        rec = KaldiRecognizer(model, wf.getframerate())
        
        # Transcrire
        results = []
        while True:
            data = wf.readframes(4000)
            if len(data) == 0:
                break
            
            if rec.AcceptWaveform(data):
                result = json.loads(rec.Result())
                if result.get("text"):
                    results.append(result["text"])
        
        # Résultat final
        final_result = json.loads(rec.FinalResult())
        if final_result.get("text"):
            results.append(final_result["text"])
        
        transcription = " ".join(results)
        
        return jsonify({
            'success': True,
            'transcription': transcription
        }), 200
        
    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/health', methods=['GET'])
def health():
    """Endpoint de santé pour vérifier que le serveur fonctionne"""
    return jsonify({'status': 'ok'}), 200

if __name__ == '__main__':
    print("🚀 Serveur de transcription démarré sur http://localhost:5001")
    print("📡 Endpoint disponible: POST /transcribe")
    app.run(host='0.0.0.0', port=5001, debug=True)
