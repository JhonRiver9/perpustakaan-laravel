<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Perpustakaan Sekolah' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 font-sans antialiased text-stone-900">

    <nav class="bg-[#fdfbf7] shadow-md border-b-2 border-amber-200 py-3 px-6 flex justify-between items-center">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-14 w-auto object-contain">
            
            <a href="{{ route('beranda') }}" class="text-3xl font-serif font-bold text-amber-950 hover:text-amber-800 transition">
                Perpustakaan
            </a>
        </div>
        
        <div>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="bg-amber-800 hover:bg-amber-700 text-white font-semibold px-6 py-2 rounded-full shadow-md transition">Dashboard &rarr;</a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 text-amber-950 hover:text-amber-800 transition text-lg group font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Masuk
                    </a>
                @endauth
            @endif
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        {{ $slot }}
    </main>

    <footer class="text-center py-8 text-stone-500 border-t border-stone-200 mt-12">
        &copy; {{ date('Y') }} Perpustakaan Sekolah. Semua hak dilindungi.
    </footer>

</body>
</html>