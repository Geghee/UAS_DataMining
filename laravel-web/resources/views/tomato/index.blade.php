<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tomato Leaf Disease Detector</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <header class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-green-700 tracking-tight sm:text-4xl">Tomato Leaf Health Scanner</h1>
            <p class="mt-2 text-lg text-gray-600">Deteksi multikelas penyakit daun tomat berbasis Kecerdasan Buatan secara Real-Time.</p>
        </header>

        @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-md">
            {{ session('error') }}
        </div>
        @endif

        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 mb-8">
            <form action="{{ route('tomato.detect') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg p-6 bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative" id="drop-zone">
                    <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <p class="text-sm text-gray-600 font-medium">Pilih foto daun tomat atau tarik ke sini</p>
                    <p class="text-xs text-gray-400 mt-1">Format: JPG, JPEG, PNG (Maks. 4MB)</p>
                    <input type="file" name="tomato_image" id="tomato_image" class="absolute inset-0 opacity-0 cursor-pointer" required onchange="previewImage(event)">
                </div>
                
                <div id="preview-container" class="hidden flex flex-col items-center">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pratinjau Gambar:</p>
                    <img id="image-preview" class="max-h-64 rounded-lg shadow-inner border" src="#" alt="Pratinjau">
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-lg shadow transition focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                    Mulai Analisis Daun
                </button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Riwayat Pemeriksaan Terakhir</h2>
            @if($histories->isEmpty())
                <p class="text-gray-500 text-sm text-center py-4">Belum ada riwayat pemeriksaan.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 text-gray-600 text-xs uppercase font-semibold">
                                <th class="pb-3">Gambar</th>
                                <th class="pb-3">Hasil Diagnosis</th>
                                <th class="pb-3">Akurasi AI</th>
                                <th class="pb-3">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @foreach($histories as $item)
                            <tr>
                                <td class="py-3"><img src="{{ asset('storage/' . $item->image_path) }}" class="w-12 h-12 object-cover rounded-md border shadow-sm"></td>
                                <td class="py-3 font-semibold text-gray-900">{{ $item->disease->name }}</td>
                                <td class="py-3"><span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">{{ $item->confidence_score }}%</span></td>
                                <td class="py-3 text-gray-500 text-xs">{{ $item->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const previewContainer = document.getElementById('preview-container');
            const previewImage = document.getElementById('image-preview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>