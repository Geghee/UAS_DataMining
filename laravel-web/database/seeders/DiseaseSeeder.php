<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Disease;

class DiseaseSeeder extends Seeder
{
    public function run(): void
    {
        $diseases = [
            [
                'name' => 'Early Blight',
                'pathogen' => 'Alternaria solani',
                'symptoms' => 'Bercak cokelat tua hingga hitam dengan lingkaran konsentris menyerupai target papan panah, biasanya muncul pertama kali pada daun tua dekat tanah.',
                'treatment' => 'Lakukan pemangkasan daun bagian bawah yang terinfeksi, hindari penyiraman dari atas daun (gunakan irigasi tetes), dan aplikasikan fungisida berbahan aktif mankozeb atau klorotalonil jika infeksi meluas.'
            ],
            [
                'name' => 'Black Spot',
                'pathogen' => 'Alternaria species',
                'symptoms' => 'Bercak hitam kecil sirkular pada permukaan daun yang lambat laun dapat menyatu dan menyebabkan daun menguning lalu gugur.',
                'treatment' => 'Jaga kebersihan lahan dari sisa tanaman musim lalu, atur jarak tanam agar sirkulasi udara baik, dan semprotkan fungisida protektif secara berkala.'
            ],
            [
                'name' => 'Bacterial Spot',
                'pathogen' => 'Xanthomonas campestris pv. vesicatoria',
                'symptoms' => 'Bercak kecil berbentuk tidak beraturan yang tampak basah (water-soaked) dikelilingi oleh halo kuning (lingkaran kuning) di sekitar bercak.',
                'treatment' => 'Hindari pengerjaan lahan saat tanaman basah untuk mencegah penyebaran bakteri, gunakan benih yang tersertifikasi bebas penyakit, dan aplikasikan bakterisida berbasis tembaga.'
            ],
            [
                'name' => 'Target Spot',
                'pathogen' => 'Corynespora cassiicola',
                'symptoms' => 'Bercak sirkular kecil berwarna cokelat dengan pusat cekung, sering kali menyerupai gejala Early Blight namun cincin konsentrisnya lebih halus.',
                'treatment' => 'Pastikan drainase tanah berjalan dengan baik, lakukan rotasi tanaman dengan komoditas non-solanaceae, dan gunakan fungisida sistemik jika diperlukan.'
            ],
            [
                'name' => 'Late Blight',
                'pathogen' => 'Phytophthora infestans',
                'symptoms' => 'Bercak besar berwarna hijau pucat hingga cokelat kehitaman yang menyebar cepat dari tepi daun. Pada kondisi lembap, muncul lapisan kapang putih di sisi bawah daun.',
                'treatment' => 'Penyakit ini sangat merusak dan cepat menular. Segera cabut dan bakar tanaman yang terinfeksi parah, kurangi kelembapan kanopi, dan gunakan fungisida spesifik oomycete.'
            ],
            [
                'name' => 'Leaf Mold',
                'pathogen' => 'Passalora fulva',
                'symptoms' => 'Permukaan atas daun menunjukkan bercak kuning pucat dengan batas tidak tegas, sementara permukaan bawah daun ditumbuhi kapang beludru berwarna zaitun hingga cokelat.',
                'treatment' => 'Tingkatkan ventilasi di dalam rumah tanam (greenhouse), jaga kelembapan relatif di bawah 85%, dan gunakan varietas tomat yang memiliki ketahanan terhadap Leaf Mold.'
            ],
            [
                'name' => 'Healthy',
                'pathogen' => '-',
                'symptoms' => 'Daun berwarna hijau segar secara merata, tidak ditemukan bercak, lesi, kapang, ataupun deformasi bentuk fisik.',
                'treatment' => 'Tanaman dalam kondisi prima. Lanjutkan perawatan rutin berupa pemupukan seimbang, penyiraman teratur, dan monitoring berkala untuk menjaga imunitas tanaman.'
            ],
        ];

        foreach ($diseases as $disease) {
            Disease::updateOrCreate(['name' => $disease['name']], $disease);
        }
    }
}