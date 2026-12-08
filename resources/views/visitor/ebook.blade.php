@extends('visitor.layout')

@section('title', 'E-Book Digital')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-3xl border-2 border-emerald-200 p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-800">
                    Koleksi E-Book Digital
                </h1>
                <p class="text-slate-600 text-sm sm:text-base mt-1">
                    Baca buku digital langsung dari layar dengan mudah dan seru!
                </p>
            </div>

            <form action="{{ route('visitor.ebook') }}" method="GET" class="w-full md:w-80">
                @if (request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <div class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul e-book..."
                        class="w-full pl-11 pr-4 py-3 rounded-2xl border-2 border-emerald-200 bg-emerald-50/40 text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:bg-white"
                    >
                    <svg class="w-5 h-5 text-emerald-500 absolute left-3.5 top-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                    </svg>
                </div>
            </form>
        </div>

        @if ($kategoris->isNotEmpty())
        <div class="flex flex-wrap gap-2 mt-5 pt-4 border-t border-slate-100">
            <a
                href="{{ route('visitor.ebook', array_filter(['search' => request('search')])) }}"
                class="px-4 py-1.5 rounded-full text-sm font-semibold transition {{ !request('kategori') ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
            >
                Semua
            </a>
            @foreach ($kategoris as $kategori)
                <a
                    href="{{ route('visitor.ebook', array_filter(['search' => request('search'), 'kategori' => $kategori->id])) }}"
                    class="px-4 py-1.5 rounded-full text-sm font-semibold transition {{ (string) request('kategori') === (string) $kategori->id ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                    {{ $kategori->nama_kategori }}
                </a>
            @endforeach
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse ($ebooks as $item)
        <div class="bg-white rounded-3xl border-2 border-emerald-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
            <div class="h-44 bg-gradient-to-br from-emerald-50 to-sky-50 flex items-center justify-center border-b border-emerald-100">
                <div class="text-center p-4">
                    <span class="text-5xl block mb-2">📱</span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">PDF E-Book</span>
                </div>
            </div>

            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 mb-2">
                        {{ $item->kategori->nama_kategori ?? 'Umum' }}
                    </span>
                    <h2 class="font-display text-lg font-bold text-slate-800 line-clamp-2 leading-snug">
                        {{ $item->judul }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">{{ $item->pengarang }} • {{ $item->tahun_terbit }}</p>
                </div>

                <a
                    href="{{ asset('storage/' . $item->file_ebook) }}"
                    target="_blank"
                    class="w-full text-center py-2.5 px-4 rounded-2xl font-display font-semibold text-sm text-white bg-emerald-500 hover:bg-emerald-600 border-b-4 border-emerald-700 active:border-b-0 active:translate-y-0.5 transition"
                >
                    Baca E-Book
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-3xl border-2 border-dashed border-slate-300 p-12 text-center">
            <span class="text-5xl block mb-3">📱</span>
            <p class="font-display text-xl font-bold text-slate-700">E-Book belum tersedia</p>
            <p class="text-slate-500 text-sm mt-1">Coba kata kunci lain atau pilih kategori lainnya.</p>
        </div>
        @endforelse
    </div>

    @if ($ebooks->hasPages())
    <div class="pt-2">
        {{ $ebooks->links() }}
    </div>
    @endif
</div>
@endsection
