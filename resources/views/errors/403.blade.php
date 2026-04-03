<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    <link rel="icon" href="{{ asset('logo/logoTM.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-gradient-to-br from-red-50 to-orange-50 min-h-screen flex items-center justify-center">
    
    <div class="max-w-4xl mx-auto px-6 py-12 text-center">
        
        <!-- Error Code -->
        <div class="mb-8">
            <h1 class="text-9xl font-bold text-orange-500">403</h1>
        </div>

        <!-- Error Message -->
        <div class="space-y-4">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800">
                Akses Ditolak
            </h2>
            
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.
                Silakan hubungi administrator jika Anda merasa ini adalah kesalahan.
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mt-8">
                <a href="/" 
                   class="px-8 py-3 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-full shadow-lg transition duration-300 transform hover:scale-105">
                    Kembali ke Beranda
                </a>
                
                @auth
                    <a href="{{ route('dashboard') }}" 
                       class="px-8 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-full shadow-lg transition duration-300 transform hover:scale-105">
                        Ke Dashboard
                    </a>
                @endauth
            </div>
        </div>

    </div>

</body>
</html>
