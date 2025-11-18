<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-primary-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #5568d3 0%, #63408b 100%);
        }
        .text-primary {
            color: #667eea;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('beasiswa.pilihan') }}" class="text-2xl font-bold text-primary">
                        Beasiswa Portal
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('beasiswa.pilihan') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">
                        Pilihan
                    </a>
                    <a href="{{ route('beasiswa.daftar') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">
                        Daftar
                    </a>
                    <a href="{{ route('beasiswa.hasil') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">
                        Hasil
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-sm mt-auto">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} Beasiswa Portal. All rights reserved.
            </p>
        </div>
    </footer>
</body>
</html>