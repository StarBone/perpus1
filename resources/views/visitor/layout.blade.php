<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan Sekolah')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Fredoka', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#FFFDF7] text-slate-800">
    <header class="bg-white border-b-2 border-amber-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-amber-100 border-2 border-amber-300 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <span class="font-display text-xl font-bold text-slate-800 block leading-tight">Perpustakaan Ceria</span>
                    <span class="text-xs text-slate-500">
                        Halo, <strong class="text-sky-600">{{ session('pengunjung.nama') }}</strong> ({{ session('pengunjung.detail') }})
                    </span>
                </div>
            </div>

            <nav class="flex items-center gap-2 sm:gap-3">
                <a
                    href="{{ route('visitor.buku') }}"
                    class="px-4 py-2.5 rounded-2xl font-display font-semibold text-sm sm:text-base border-b-4 transition {{ request()->routeIs('visitor.buku') ? 'bg-sky-500 text-white border-sky-700' : 'bg-sky-50 text-sky-700 border-sky-200 hover:bg-sky-100' }}"
                >
                    📚 Buku Perpustakaan
                </a>
                <a
                    href="{{ route('visitor.ebook') }}"
                    class="px-4 py-2.5 rounded-2xl font-display font-semibold text-sm sm:text-base border-b-4 transition {{ request()->routeIs('visitor.ebook') ? 'bg-emerald-500 text-white border-emerald-700' : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' }}"
                >
                    📱 E-Book Digital
                </a>
                <form action="{{ route('visitor.keluar') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="px-4 py-2.5 rounded-2xl font-semibold text-sm bg-rose-50 text-rose-600 border-2 border-rose-200 hover:bg-rose-100 transition cursor-pointer"
                    >
                        Keluar
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        @yield('content')
    </main>
</body>
</html>
