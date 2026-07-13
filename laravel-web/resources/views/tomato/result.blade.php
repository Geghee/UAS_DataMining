<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosis - Tomato Leaf Disease Detector</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="max-w-4xl mx-auto px-4 py-8">
        
        <div class="mb-6">
            <a href="{{ route('tomato.index') }}" class="inline-flex items-center text-sm font-medium text-green-600 hover:text-green-700">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden grid grid-cols-1 md:grid-cols-2">
            
            <div class="bg-gray-900 p-4 flex items-center justify-center min-h-[300px]">
                <img src="{{ asset('storage/' . $history->image_path) }}" alt="Daun yang discan" class="max-h-96 w-full object-contain rounded-lg shadow-md border border-gray-700">
            </div>

            <div class="p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Hasil Analisis AI</span>
                        <span class="px-2.5 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold shadow-sm">
                            Confidence: {{ $history->confidence_score }}%
                        </span>
                    </div>

                    <h2 class="text-2xl font-extrabold text-gray-900 mb-1">{{ $history->disease->name }}</h2>
                    @if($history->disease->pathogen !== '-')
                        <p class="text-sm italic text-gray-500 mb-4">Agen Patogen: {{ $history->disease->pathogen }}</p>
                    @else
                        <div class="mb-4"></div>
                    @endif

                    <div class="mb-4">
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Gejala Klinis:</h3>
                        <p class="text-sm text-gray-600 leading-relaxed bg-gray-50 p-3 rounded-md border border-gray-100">{{ $history->disease->symptoms }}</p>
                    </div>

                    <div>
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Rekomendasi Tindakan & Penanganan:</h3>
                        <p class="text-sm text-green-800 leading-relaxed bg-green-50 p-3 rounded-md border border-green-100 font-medium">{{ $history->disease->treatment }}</p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 text-right">Diperiksa pada: {{ $history->created_at->format('d M Y, H:i') }} WIB</p>
                </div>
            </div>
        </div>

    </div>
</body>
</html>