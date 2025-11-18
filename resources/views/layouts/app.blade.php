<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beasiswa Pesat - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-primary { 
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); 
        }
        
        .btn-primary-gradient { 
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            transition: all 0.3s;
        }
        .btn-primary-gradient:hover { 
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(30, 64, 175, 0.4); 
        }

        /* Header dengan foto */
        .header-bg {
            background-image: url('{{ asset('image/pesat1.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        .header-overlay {
            background: rgba(0, 0, 0, 0.4);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex flex-col">
        
        <!-- Header dengan Background Foto -->
        <header class="header-bg text-white py-10 shadow-xl relative">
            <div class="header-overlay absolute inset-0"></div>
            <div class="container mx-auto px-4 text-center relative z-10">
                <h1 class="text-5xl font-extrabold mb-2 drop-shadow-lg">
                    Beasiswa <span class="text-yellow-300">PESAT</span>
                </h1>
                <p class="text-lg drop-shadow-md">SMK Informatika Pesat - Birul walidain</p>
            </div>
        </header>

        <!-- Navigation -->
        <nav class="bg-white shadow-lg sticky top-0 z-50">
            <div class="container mx-auto px-4">
                <div class="flex justify-center space-x-2 sm:space-x-6 py-3">
                    <a href="{{ route('beasiswa.pilihan') }}" 
                       class="px-4 sm:px-6 py-2 rounded-xl font-semibold transition
                             {{ request()->routeIs('beasiswa.pilihan') ? 'gradient-primary text-white shadow-md' : 'text-gray-600 hover:bg-blue-50' }}">
                        Pilihan Beasiswa
                    </a>
                    
                    <a href="{{ route('beasiswa.daftar') }}" 
                       class="px-4 sm:px-6 py-2 rounded-xl font-semibold transition
                             {{ request()->routeIs('beasiswa.daftar') ? 'gradient-primary text-white shadow-md' : 'text-gray-600 hover:bg-blue-50' }}">
                        Daftar
                    </a>
                    
                    <a href="{{ route('beasiswa.hasil') }}" 
                       class="px-4 sm:px-6 py-2 rounded-xl font-semibold transition
                             {{ request()->routeIs('beasiswa.hasil') ? 'gradient-primary text-white shadow-md' : 'text-gray-600 hover:bg-blue-50' }}">
                        Hasil Ajuan
                    </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow container mx-auto px-4 py-12">
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="bg-gray-800 text-gray-400 py-4 mt-auto">
            <div class="container mx-auto px-4 text-center text-sm">
                &copy; {{ date('Y') }} Beasiswa Pesat. Dikelola oleh Nugraha Algeio.
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>