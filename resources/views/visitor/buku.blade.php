@extends('visitor.layout')

@section('title', 'Buku Perpustakaan')

@section('content')
<div
    x-data="{
        openDetail: false,
        detail: {
            judul: '',
            pengarang: '',
            penerbit: '',
            tahun: '',
            kategori: '',
            rak: '',
            stok: '',
            cover: '',
        }
    }"
    class="space-y-6"
>
    <div class="bg-white rounded-3xl border-2 border-sky-200 p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-800">
                    Koleksi Buku Perpustakaan
                </h1>
                <p class="text-slate-600 text-sm sm:text-base mt-1">
                    Cari buku favoritmu dan lihat di rak mana buku itu berada!
                </p>
            </div>

            <form action="{{ route('visitor.buku') }}" method="GET" class="w-full md:w-80">
                @if (request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <div class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul atau pengarang..."
                        class="w-full pl-11 pr-4 py-3 rounded-2xl border-2 border-sky-200 bg-sky-50/40 text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:bg-white"
                    >
                    <svg class="w-5 h-5 text-sky-500 absolute left-3.5 top-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                    </svg>
                </div>
            </form>
        </div>

        @if ($kategoris->isNotEmpty())
        <div class="flex flex-wrap gap-2 mt-5 pt-4 border-t border-slate-100">
            <a
                href="{{ route('visitor.buku', array_filter(['search' => request('search')])) }}"
                class="px-4 py-1.5 rounded-full text-sm font-semibold transition {{ !request('kategori') ? 'bg-sky-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
            >
                Semua
            </a>
            @foreach ($kategoris as $kategori)
                <a
                    href="{{ route('visitor.buku', array_filter(['search' => request('search'), 'kategori' => $kategori->id])) }}"
                    class="px-4 py-1.5 rounded-full text-sm font-semibold transition {{ (string) request('kategori') === (string) $kategori->id ? 'bg-sky-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                    {{ $kategori->nama_kategori }}
                </a>
            @endforeach
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse ($bukus as $item)
        <div class="bg-white rounded-3xl border-2 border-amber-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
            <div class="h-52 bg-amber-50 flex items-center justify-center overflow-hidden border-b border-amber-100">
                @if ($item->cover_buku)
                    <img src="{{ asset('storage/' . $item->cover_buku) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                @else
                    <div class="text-center p-4">
                        <span class="text-5xl block mb-2">📖</span>
                        <span class="text-xs font-semibold text-amber-700">Belum ada cover</span>
                    </div>
                @endif
            </div>

            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-sky-100 text-sky-700 mb-2">
                        {{ $item->kategori->nama_kategori ?? 'Umum' }}
                    </span>
                    <h2 class="font-display text-lg font-bold text-slate-800 line-clamp-2 leading-snug">
                        {{ $item->judul }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">{{ $item->pengarang }}</p>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="font-semibold text-slate-600">
                        Rak: <strong class="text-amber-700">{{ $item->rak->nama_rak ?? '-' }}</strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-full font-bold {{ $item->jumlah_stok > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        Stok: {{ $item->jumlah_stok }}
                    </span>
                </div>

                <button
                    type="button"
                    @click="
                        detail = {
                            judul: @js($item->judul),
                            pengarang: @js($item->pengarang),
                            penerbit: @js($item->penerbit),
                            tahun: @js($item->tahun_terbit),
                            kategori: @js($item->kategori->nama_kategori ?? '-'),
                            rak: @js($item->rak->nama_rak ?? '-'),
                            stok: @js($item->jumlah_stok),
                            cover: @js($item->cover_buku ? asset('storage/' . $item->cover_buku) : ''),
                        };
                        openDetail = true;
                    "
                    class="w-full py-2.5 px-4 rounded-2xl font-display font-semibold text-sm text-white bg-amber-500 hover:bg-amber-600 border-b-4 border-amber-700 active:border-b-0 active:translate-y-0.5 transition cursor-pointer"
                >
                    Lihat Detail Buku
                </button>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-3xl border-2 border-dashed border-slate-300 p-12 text-center">
            <span class="text-5xl block mb-3">🔍</span>
            <p class="font-display text-xl font-bold text-slate-700">Buku tidak ditemukan</p>
            <p class="text-slate-500 text-sm mt-1">Coba kata kunci lain atau pilih kategori lainnya.</p>
        </div>
        @endforelse
    </div>

    @if ($bukus->hasPages())
    <div class="pt-2">
        {{ $bukus->links() }}
    </div>
    @endif

    {{-- Modal Detail Buku --}}
    <div
        x-show="openDetail"
        x-cloak
        x-transition.opacity
        @keydown.escape.window="openDetail = false"
        @click.self="openDetail = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div class="bg-white rounded-3xl border-2 border-amber-200 shadow-xl w-full max-w-xl p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="font-display text-xl font-bold text-slate-800">Detail Buku</h3>
                <button type="button" @click="openDetail = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 font-bold">✕</button>
            </div>

            <div class="flex flex-col sm:flex-row gap-5">
                <div class="shrink-0 flex justify-center">
                    <template x-if="detail.cover">
                        <img :src="detail.cover" :alt="detail.judul" class="w-36 h-48 object-cover rounded-2xl border-2 border-amber-200">
                    </template>
                    <template x-if="!detail.cover">
                        <div class="w-36 h-48 rounded-2xl border-2 border-amber-200 bg-amber-50 flex items-center justify-center text-4xl">
                            📖
                        </div>
                    </template>
                </div>

                <dl class="grid grid-cols-2 gap-3 text-sm flex-1">
                    <div class="col-span-2">
                        <dt class="text-slate-500 text-xs">Judul Buku</dt>
                        <dd class="font-bold text-slate-800 text-base" x-text="detail.judul"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">Pengarang</dt>
                        <dd class="font-semibold text-slate-800" x-text="detail.pengarang"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">Penerbit</dt>
                        <dd class="font-semibold text-slate-800" x-text="detail.penerbit"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">Kategori</dt>
                        <dd class="font-semibold text-slate-800" x-text="detail.kategori"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">Tahun Terbit</dt>
                        <dd class="font-semibold text-slate-800" x-text="detail.tahun"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">Lokasi Rak</dt>
                        <dd class="font-bold text-amber-700" x-text="detail.rak"></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 text-xs">Stok Tersedia</dt>
                        <dd class="font-bold text-emerald-700" x-text="detail.stok"></dd>
                    </div>
                </dl>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" @click="openDetail = false" class="px-5 py-2.5 rounded-2xl font-display font-semibold text-sm bg-slate-100 hover:bg-slate-200 text-slate-700 cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
