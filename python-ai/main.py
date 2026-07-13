
from fastapi import FastAPI, File, UploadFile
from fastapi.responses import JSONResponse
from ultralytics import YOLO
import os
import shutil

app = FastAPI(
    title="Tomato Leaf Disease Detection API",
    description="API Gateway untuk mendeteksi penyakit daun tomat menggunakan YOLO"
)

# 1. Tentukan jalur ke model YOLO
# Jika Anda belum melatih model sendiri dengan dataset dari paper,
# Anda bisa mengganti "models/best.pt" menjadi "yolov8n.pt" sementara waktu untuk uji coba (YOLO akan otomatis mengunduhnya)
# Mengunci posisi folder tempat main.py berada
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR,"models", "best.pt")

if os.path.exists(MODEL_PATH):
    model = YOLO(MODEL_PATH)
    print(# Cek jika model berhasil dimuat
        f"=== SUKSES: Model YOLO berhasil dimuat dari {MODEL_PATH} ==="
    )
else:
    # Menggunakan pre-trained model bawaan Ultralytics sebagai cadangan/testing awal
    model = YOLO("yolov8n.pt")
    print(
        "=== PERINGATAN: File best.pt tidak ditemukan. Menggunakan YOLOv8n default untuk uji coba ==="
    )


@app.post("/predict")
async def predict_disease(file: UploadFile = File(...)):
    try:
        # 2. Buat folder temporary jika belum ada untuk menyimpan gambar masuk
        temp_dir = "temp_uploads"
        os.makedirs(temp_dir, exist_ok=True)

        # 3. Simpan file yang dikirim dari Laravel ke folder temporary
        file_path = os.path.join(temp_dir, file.filename)
        with open(file_path, "wb") as buffer:
            shutil.copyfileobj(file.file, buffer)

        # 4. Jalankan inferensi / prediksi menggunakan YOLO
        results = model(file_path)

        # 5. Ambil hasil prediksi
        result = results[0]

        # Jika YOLO menemukan kotak pembatas (objek penyakit) pada daun
        # Jika YOLO menemukan kotak pembatas (objek penyakit) pada daun
        if len(result.boxes) > 0:
            # Ambil deteksi dengan tingkat keyakinan (confidence score) tertinggi
            best_box = result.boxes[0]
            class_id = int(best_box.cls[0])
            confidence = float(best_box.conf[0])

            # Mengambil nama kelas asli dari model (Contoh: "Tomato___Early_blight")
            raw_disease_name = model.names[class_id]
            
            # Opsi Pembersihan: Mengubah "Tomato___Early_blight" menjadi "Tomato Early blight" atau sesuai database
            # Kita ganti triple underscore '___' menjadi spasi tunggal ' '
            disease_name = raw_disease_name.replace("___", " ")
            
        else:
            # Jika tidak ada objek penyakit yang terdeteksi, anggap tanaman Sehat
            disease_name = "Tomato Healthy"
            confidence = 1.0

        # 6. Hapus file gambar temporary setelah selesai diproses agar penyimpanan tidak penuh
        if os.path.exists(file_path):
            os.remove(file_path)

        # 7. Kembalikan respons JSON sesuai format yang diminta Laravel Controller
        return {
            "status": "success",
            "disease": disease_name,
            "confidence": round(confidence * 100, 2)
        }

    except Exception as e:
        return JSONResponse(
            status_code=500,
            content={"status": "error", "message": str(e)}
        )


@app.get("/")
def read_root():
    return {"message": "Server API AI Daun Tomat Aktif!"}