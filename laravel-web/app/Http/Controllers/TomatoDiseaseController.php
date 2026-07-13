<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Disease;
use App\Models\ScanHistory;

class TomatoDiseaseController extends Controller
{
    // 1. Menampilkan halaman form upload
    public function index()
    {
        // Mengambil riwayat scan terakhir untuk ditampilkan di dashboard bawah (opsional)
        $histories = ScanHistory::with('disease')->latest()->take(5)->get();
        return view('tomato.index', compact('histories'));
    }

    // 2. Memproses deteksi gambar dari form
    public function detect(Request $request)
    {
        // Validasi input gambar
        $request->validate([
            'tomato_image' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        $image = $request->file('tomato_image');

        try {
            // KIRIM GAMBAR KE PYTHON API (Port 8001 yang akan kita buat di Tahap 5)
            $response = Http::attach(
                'file', 
                file_get_contents($image), 
                $image->getClientOriginalName()
            )->post('http://127.0.0.1:8001/predict');

            // Cek jika koneksi ke Python API gagal
            if ($response->failed()) {
                return back()->with('error', 'Gagal terhubung ke Server AI Python. Pastikan server Python sudah aktif.');
            }

            $aiResult = $response->json();

            // Jika respons AI sukses, cari detail penanganannya di database MySQL
            if (isset($aiResult['status']) && $aiResult['status'] === 'success') {
                $rawDiseaseName = $aiResult['disease']; // Hasil dari AI: "Tomato___Early_blight"
                $confidence = $aiResult['confidence'];

                // Ubah "Tomato___Early_blight" menjadi "Tomato Early blight" agar cocok dengan DB
                $diseaseName = str_replace('___', ' ', $rawDiseaseName);

                // Sekarang query ke DB akan aman dan sinkron
                $diseaseInfo = Disease::where('name', $diseaseName)->first();
                
                // ... sisa kode ke bawah tetap sama ...

                if (!$diseaseInfo) {
                    return back()->with('error', 'Penyakit tidak dikenali dalam basis data lokal.');
                }

                // Simpan file gambar ke folder public/storage/scans
                $imagePath = $image->store('scans', 'public');

                // Simpan data ke tabel riwayat (scan_histories)
                $history = ScanHistory::create([
                    'image_path' => $imagePath,
                    'disease_id' => $diseaseInfo->id,
                    'confidence_score' => $confidence,
                ]);

                // Alihkan ke halaman hasil dengan membawa ID riwayat scan
                return redirect()->route('tomato.result', $history->id);
            }

            return back()->with('error', 'Terjadi kesalahan pada pemrosesan model AI.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // 3. Menampilkan halaman hasil deteksi
    public function result($id)
    {
        $history = ScanHistory::with('disease')->findOrFail($id);
        return view('tomato.result', compact('history'));
    }
}