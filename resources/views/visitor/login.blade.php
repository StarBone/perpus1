<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Fredoka', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#FFFDF7] text-slate-800 flex flex-col justify-between">
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div
            x-data="{
                query: '',
                results: [],
                loading: false,
                selected: null,
                async searchNames() {
                    this.selected = null;
                    if (this.query.trim().length < 1) {
                        this.results = [];
                        return;
                    }
                    this.loading = true;
                    try {
                        const res = await fetch(`{{ route('visitor.search') }}?q=${encodeURIComponent(this.query.trim())}`);
                        this.results = await res.json();
                    } catch (e) {
                        this.results = [];
                    } finally {
                        this.loading = false;
                    }
                },
                pick(item) {
                    this.selected = item;
                    this.query = item.nama;
                    this.results = [];
                }
            }"
            class="w-full max-w-lg"
        >
            <div class="bg-white rounded-3xl border-2 border-amber-200 shadow-lg p-6 sm:p-8">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-amber-100 border-2 border-amber-300 mb-4">
                        <svg class="w-11 h-11 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-slate-800 tracking-tight">
                        Selamat Datang!
                    </h1>
                    <p class="mt-2 text-slate-600 text-base">
                        Ketik namamu di bawah ini untuk masuk ke perpustakaan.
                    </p>
                </div>

                <form action="{{ route('visitor.masuk') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tipe" :value="selected ? selected.tipe : ''">
                    <input type="hidden" name="id" :value="selected ? selected.id : ''">

                    <div class="relative">
                        <label for="nama-pengunjung" class="block text-sm font-semibold text-slate-700 mb-2">
                            Siapa namamu?
                        </label>
                        <div class="relative">
                            <input
                                id="nama-pengunjung"
                                type="text"
                                x-model="query"
                                @input.debounce.250ms="searchNames()"
                                autocomplete="off"
                                placeholder="Contoh: Budi Santoso..."
                                class="w-full px-5 py-4 text-lg rounded-2xl border-2 border-sky-200 bg-sky-50/40 text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:bg-white transition"
                            >
                            <div x-show="loading" class="absolute inset-y-0 right-4 flex items-center">
                                <svg class="animate-spin h-5 w-5 text-sky-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                            </div>
                        </div>

                        <div
                            x-show="results.length > 0"
                            x-transition
                            class="mt-2 bg-white border-2 border-sky-200 rounded-2xl shadow-lg overflow-hidden divide-y divide-slate-100 max-h-64 overflow-y-auto"
                        >
                            <template x-for="item in results" :key="`${item.tipe}-${item.id}`">
                                <button
                                    type="button"
                                    @click="pick(item)"
                                    class="w-full px-4 py-3.5 text-left hover:bg-sky-50 flex items-center justify-between gap-3 transition"
                                >
                                    <div>
                                        <p class="font-semibold text-slate-800 text-base" x-text="item.nama"></p>
                                        <p class="text-xs text-slate-500" x-text="item.detail"></p>
                                    </div>
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-bold"
                                        :class="item.tipe === 'siswa' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'"
                                        x-text="item.label"
                                    ></span>
                                </button>
                            </template>
                        </div>

                        <p
                            x-show="query.trim().length > 0 && !loading && results.length === 0 && !selected"
                            class="mt-2 text-sm text-rose-600 font-medium"
                        >
                            Nama belum ditemukan. Coba periksa ejaan namamu ya!
                        </p>
                    </div>

                    <div
                        x-show="selected"
                        x-transition
                        class="p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-between"
                    >
                        <div>
                            <p class="text-xs font-semibold text-emerald-700 uppercase">Nama Terpilih</p>
                            <p class="font-bold text-slate-800 text-lg" x-text="selected?.nama"></p>
                            <p class="text-sm text-slate-600" x-text="`${selected?.label} • ${selected?.detail}`"></p>
                        </div>
                        <span class="text-2xl">🎉</span>
                    </div>

                    <button
                        type="submit"
                        :disabled="!selected"
                        class="w-full py-4 px-6 rounded-2xl font-display text-xl font-bold text-white bg-sky-500 hover:bg-sky-600 border-b-4 border-sky-700 active:border-b-0 active:translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed disabled:active:translate-y-0 disabled:border-b-4 transition cursor-pointer"
                    >
                        Masuk Perpustakaan
                    </button>
                </form>
            </div>
        </div>
    </main>

    <footer class="py-4 text-center text-xs text-slate-500">
        @if (Route::has('login'))
            <a href="{{ route('login') }}" class="hover:underline">Login Petugas / Admin</a>
        @endif
    </footer>
</body>
</html>
