<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Buku & Ebook') }}
        </h2>
    </x-slot>

    <section x-data="{
        Url: @js(old('_method') === 'PUT' && old('buku_id') ? route('buku.update', old('buku_id')) : ''),
        Id: @js(old('_method') === 'PUT' ? old('buku_id', '') : ''),
        openModal: false,
        openEditModal: false,
        openHapusModal: false,
        openDetailModal: false,
        ebookUrl: '',
        openTambahEbookModal: false,
        openEditEbookModal: false,
        openHapusEbookModal: false,
        editEbook: {
            kode_buku: '',
            judul: '',
            pengarang: '',
            penerbit: '',
            tahun_terbit: '',
            kategori_id: '',
        },
        detail: {
            kodeBuku: '',
            judul: '',
            pengarang: '',
            penerbit: '',
            tahunTerbit: '',
            kategori: '',
            lokasiRak: '',
            stok: '',
            kondisi: '',
            coverUrl: '',
        },
        edit: {
            kodeBuku: '',
            judul: '',
            pengarang: '',
            penerbit: '',
            tahunTerbit: '',
            kategori: '',
            lokasiRak: '',
            stok: '',
            kondisi: '',
        }
    }" class="flex flex-col gap-6">
        @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition class="flex sm:items-center p-4 mb-4 text-sm text-fg-success-strong rounded-base bg-success-soft" role="alert">
            <svg class="w-4 h-4 shrink-0 mt-0.5 md:mt-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            <span class="sr-only">Info</span>
            <div class="ms-2 text-sm ">
                {{ session('success') }}
            </div>
            <button type="button" @click="show = false" class="ms-auto -mx-1.5 -my-1.5 rounded focus:ring-2 focus:ring-success-medium p-1.5 hover:bg-success-medium inline-flex items-center justify-center h-8 w-8 shrink-0 shrink-0" data-dismiss-target="#alert-3" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
            </button>
        </div>
        @endif

        <div class="relative overflow-x-auto bg-card shadow-xs rounded-base border border-border">
            <div class="flex items-center justify-between flex-wrap p-4">
                <button @click="openModal = true" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
                    Tambah Buku
                </button>
                <div class="flex gap-3 items-center">
                    <a href="{{ route('kategori.index') }}" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
                        Tambah Kategori
                    </a>
                    <form action="{{ route('buku.index') }}" method="GET">
                        <label for="search-buku" class="sr-only">Cari buku</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" id="search-buku" class="block w-full max-w-96 ps-9 pe-14 py-2 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Cari buku">
                            <div class="absolute inset-y-0 end-0 flex items-center pe-2 pointer-events-none">
                                <kbd class="px-2 py-0.5 text-xs font-semibold text-heading bg-card border border-default-medium rounded-base">Enter</kbd>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-card border-b rounded-base border-border">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">No</th>
                        <th scope="col" class="px-6 py-3 font-medium">Kode Buku</th>
                        <th scope="col" class="px-6 py-3 font-medium">Judul</th>
                        <th scope="col" class="px-6 py-3 font-medium">Kategori</th>
                        <th scope="col" class="px-6 py-3 font-medium">Lokasi Rak</th>
                        <th scope="col" class="px-6 py-3 font-medium">Stok</th>
                        <th scope="col" class="px-6 py-3 font-medium">Kondisi</th>
                        <th scope="col" class="px-6 py-3 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                    <tr class="bg-card border-b border-border hover:bg-zinc-100 dark:hover:bg-zinc-800">
                        <td class="px-6 py-4">{{ $data->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4">{{ $item->kode_buku }}</td>
                        <td class="px-6 py-4">{{ $item->judul }}</td>
                        <td class="px-6 py-4">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $item->rak->nama_rak ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $item->jumlah_stok }}</td>
                        <td class="px-6 py-4">{{ $item->kondisi }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-3">
                                <button
                                    type="button"
                                    @click="detail = {
                                        kodeBuku: @js($item->kode_buku),
                                        judul: @js($item->judul),
                                        pengarang: @js($item->pengarang),
                                        penerbit: @js($item->penerbit),
                                        tahunTerbit: @js($item->tahun_terbit),
                                        kategori: @js($item->kategori->nama_kategori ?? '-'),
                                        lokasiRak: @js($item->rak->nama_rak ?? '-'),
                                        stok: @js($item->jumlah_stok),
                                        kondisi: @js($item->kondisi),
                                        coverUrl: @js($item->cover_buku ? asset('storage/' . $item->cover_buku) : ''),
                                    }; openDetailModal = true"
                                    class="text-emerald-600 hover:underline font-bold text-xs cursor-pointer"
                                >
                                    Detail
                                </button>
                                <button
                                    type="button"
                                    Url = @js(route('buku.update', $item));
                                    @click="edit = {
                                        kodeBuku: @js($item->kode_buku),
                                        judul: @js($item->judul),
                                        pengarang: @js($item->pengarang),
                                        penerbit: @js($item->penerbit),
                                        tahunTerbit: @js($item->tahun_terbit),
                                        kategori: @js($item->kategori_id),
                                        lokasiRak: @js($item->rak_id),
                                        stok: @js($item->jumlah_stok),
                                        kondisi: @js($item->kondisi),
                                    }; openEditModal = true"
                                    class="text-blue-600 hover:underline font-bold text-xs cursor-pointer"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    @click="openHapusModal = true;
                                    Url = @js(route('buku.destroy', $item));
                                    Id = @js($item->getKey());"
                                    class="text-rose-600 hover:underline font-bold text-xs cursor-pointer"
                                >
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-slate-400">Belum ada data buku.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-6 py-4">
                {{ $data->links() }}
            </div>
        </div>

        {{-- Tabel E-Book --}}
        <div class="relative overflow-x-auto bg-card shadow-xs rounded-base border border-border">
            <div class="flex items-center justify-between flex-wrap gap-4 p-4">
                <div class="flex items-center gap-3">
                    <h3 class="text-base font-semibold text-heading">Data E-Book</h3>
                    <button @click="openTambahEbookModal = true" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
                        Tambah E-Book
                    </button>
                </div>
                <form action="{{ route('buku.index') }}" method="GET">
                    @if (request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <label for="search-ebook" class="sr-only">Cari e-book</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                        </div>
                        <input type="text" name="search_ebook" value="{{ request('search_ebook') }}" id="search-ebook" class="block w-full max-w-96 ps-9 pe-14 py-2 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Cari e-book">
                        <div class="absolute inset-y-0 end-0 flex items-center pe-2 pointer-events-none">
                            <kbd class="px-2 py-0.5 text-xs font-semibold text-heading bg-card border border-default-medium rounded-base">Enter</kbd>
                        </div>
                    </div>
                </form>
            </div>

            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-card border-b rounded-base border-border">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">No</th>
                        <th scope="col" class="px-6 py-3 font-medium">Kode Buku</th>
                        <th scope="col" class="px-6 py-3 font-medium">Judul</th>
                        <th scope="col" class="px-6 py-3 font-medium">Pengarang</th>
                        <th scope="col" class="px-6 py-3 font-medium">Kategori</th>
                        <th scope="col" class="px-6 py-3 font-medium">Tahun</th>
                        <th scope="col" class="px-6 py-3 font-medium">File</th>
                        <th scope="col" class="px-6 py-3 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ebooks as $item)
                    <tr class="bg-card border-b border-border hover:bg-zinc-100 dark:hover:bg-zinc-800">
                        <td class="px-6 py-4">{{ $ebooks->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4">{{ $item->kode_buku }}</td>
                        <td class="px-6 py-4">{{ $item->judul }}</td>
                        <td class="px-6 py-4">{{ $item->pengarang }}</td>
                        <td class="px-6 py-4">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $item->tahun_terbit }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ asset('storage/' . $item->file_ebook) }}" target="_blank" class="text-blue-600 hover:underline font-medium text-xs">
                                Lihat PDF
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-3">
                                <button
                                    type="button"
                                    @click="
                                        ebookUrl = @js(route('buku.ebook.update', $item));
                                        editEbook = {
                                            kode_buku: @js($item->kode_buku),
                                            judul: @js($item->judul),
                                            pengarang: @js($item->pengarang),
                                            penerbit: @js($item->penerbit),
                                            tahun_terbit: @js($item->tahun_terbit),
                                            kategori_id: @js($item->kategori_id),
                                        };
                                        openEditEbookModal = true;
                                    "
                                    class="text-blue-600 hover:underline font-bold text-xs cursor-pointer"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    @click="
                                        ebookUrl = @js(route('buku.ebook.destroy', $item));
                                        openHapusEbookModal = true;
                                    "
                                    class="text-rose-600 hover:underline font-bold text-xs cursor-pointer"
                                >
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-slate-400">Belum ada data e-book.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-6 py-4">
                {{ $ebooks->links() }}
            </div>
        </div>

        <!-- Modal Detail -->
        <div
            x-show="openDetailModal"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="openDetailModal = false"
            @click.self="openDetailModal = false"
            tabindex="-1"
            role="dialog"
            aria-modal="true"
            aria-labelledby="detail-buku-title"
            :aria-hidden="!openDetailModal"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4"
        >
            <div class="w-full max-w-2xl">
                <div class="bg-card border border-border rounded-base shadow-sm p-4 md:p-6">
                    <div class="flex items-center justify-between border-b border-border pb-4 md:pb-5">
                        <h3 id="detail-buku-title" class="text-lg font-medium text-heading">Detail Buku</h3>
                        <button
                            @click="openDetailModal = false"
                            type="button"
                            class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 inline-flex justify-center items-center"
                            aria-label="Tutup detail"
                        >
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                        </button>
                    </div>
                    <div class="py-4 flex flex-col sm:flex-row gap-6">
                        <div class="shrink-0 flex justify-center sm:justify-start">
                            <template x-if="detail.coverUrl">
                                <img :src="detail.coverUrl" :alt="detail.judul" class="w-36 h-48 object-cover rounded-base border border-border shadow-xs">
                            </template>
                            <template x-if="!detail.coverUrl">
                                <div class="w-36 h-48 rounded-base border border-border bg-neutral-tertiary-medium flex items-center justify-center text-xs text-body text-center px-3">
                                    Tidak ada cover
                                </div>
                            </template>
                        </div>
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 flex-1">
                        <div>
                            <dt class="text-sm text-body">Kode Buku</dt>
                            <dd class="mt-1 font-medium text-heading" x-text="detail.kodeBuku"></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-body">Judul</dt>
                            <dd class="mt-1 font-medium text-heading" x-text="detail.judul"></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-body">Pengarang</dt>
                            <dd class="mt-1 font-medium text-heading" x-text="detail.pengarang"></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-body">Penerbit</dt>
                            <dd class="mt-1 font-medium text-heading" x-text="detail.penerbit"></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-body">Tahun Terbit</dt>
                            <dd class="mt-1 font-medium text-heading" x-text="detail.tahunTerbit"></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-body">Kategori</dt>
                            <dd class="mt-1 font-medium text-heading" x-text="detail.kategori"></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-body">Lokasi Rak</dt>
                            <dd class="mt-1 font-medium text-heading" x-text="detail.lokasiRak"></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-body">Stok</dt>
                            <dd class="mt-1 font-medium text-heading" x-text="detail.stok"></dd>
                        </div>
                        <div>
                            <dt class="text-sm text-body">Kondisi</dt>
                            <dd class="mt-1 font-medium text-heading" x-text="detail.kondisi"></dd>
                        </div>
                        </dl>
                    </div>
                    <div class="flex justify-end border-t border-border pt-4">
                        <button
                            @click="openDetailModal = false"
                            type="button"
                            class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div
            x-show="openModal"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="openModal = false"
            @click.self="openModal = false"
            id="tambah-buku-modal"
            tabindex="-1"
            :aria-hidden="!openModal"
            class="flex overflow-y-auto overflow-x-hidden fixed inset-0 z-50 justify-center items-center w-full h-full bg-black/50"
        >
            <div class="relative p-4 w-full max-w-md max-h-full">
                <!-- Modal content -->
                <div class="relative flex max-h-screen flex-col bg-card border border-border rounded-base shadow-sm p-4 md:p-6">
                    <!-- Modal header -->
                    <div class="flex shrink-0 items-center justify-between border-b border-border pb-4 md:pb-5">
                        <h3 class="text-lg font-medium text-heading">
                            Tambah Buku
                        </h3>
                        <button @click="openModal = false" type="button" class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" class="flex min-h-0 flex-1 flex-col">
                        @csrf
                        <div class="min-h-0 flex-1 overflow-y-auto">
                            <div class="grid grid-cols-2 gap-4 py-4 md:py-6">
                                <div class="col-span-2">
                                    <label for="kode_buku" class="block mb-2.5 text-sm font-medium text-heading">Kode Buku</label>
                                    <input type="text" name="kode_buku" id="kode_buku" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                    @error('kode_buku')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-span-2">
                                    <label for="judul" class="block mb-2.5 text-sm font-medium text-heading">Judul</label>
                                    <input type="text" name="judul" id="judul" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                    @error('judul')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-span-2">
                                    <label for="pengarang" class="block mb-2.5 text-sm font-medium text-heading">Pengarang</label>
                                    <input type="text" name="pengarang" id="pengarang" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                    @error('pengarang')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-span-2">
                                    <label for="penerbit" class="block mb-2.5 text-sm font-medium text-heading">Penerbit</label>
                                    <input type="text" name="penerbit" id="penerbit" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                    @error('penerbit')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-span-2">
                                    <label for="tahun_terbit" class="block mb-2.5 text-sm font-medium text-heading">Tahun Terbit</label>
                                    <input type="text" name="tahun_terbit" id="tahun_terbit" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                    @error('tahun_terbit')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-span-2 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div class="">
                                        <label for="kategori" class="block mb-2.5 text-sm font-medium text-heading">Kategori</label>
                                        <select name="kategori_id" id="kategori" class="block w-full px-3 py-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" required>
                                            <option selected>Pilih Kategori</option>
                                            @foreach($kategoris as $kat)
                                                <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                                    {{ $kat->kode_kategori }} - {{ $kat->nama_kategori }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="">
                                        <label for="rak" class="block mb-2.5 text-sm font-medium text-heading">Lokasi Rak</label>
                                        <select name="rak_id" id="rak" class="block w-full px-3 py-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                                            <option selected>Pilih Rak</option>
                                            @foreach($raks as $rak)
                                                <option value="{{ $rak->id }}" {{ old('rak_id') == $rak->id ? 'selected' : '' }}>
                                                    {{ $rak->nama_rak }} - {{ $rak->posisi_baris }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('lokasi_rak')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-span-2">
                                    <label for="kondisi" class="block mb-2.5 text-sm font-medium text-heading">Kondisi</label>
                                    <select name="kondisi" id="kondisi" class="block w-full px-3 py-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                                        <option selected>Pilih Kondisi</option>
                                        <option value="Baik">Baik</option>
                                        <option value="Rusak Ringan">Rusak Ringan</option>
                                        <option value="Rusak Berat">Rusak Berat</option>
                                    </select>
                                    @error('kondisi')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-span-2">
                                    <label for="cover_buku" class="block mb-2.5 text-sm font-medium text-heading">Cover Buku (Opsional)</label>
                                    <input type="file" name="cover_buku" id="cover_buku" accept="image/*" class="block w-full text-sm text-body border border-border rounded-base cursor-pointer bg-card p-2">
                                    @error('cover_buku')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center justify-end space-x-2 border-t border-border pt-4 md:pt-6">
                            <button @click="openModal = false" type="button" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
                            <button type="submit" class="inline-flex items-center  text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div
            x-show="openEditModal"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="openEditModal = false"
            @click.self="openEditModal = false"
            id="edit-kategori-modal"
            tabindex="-1"
            :aria-hidden="!openEditModal"
            class="flex overflow-y-auto overflow-x-hidden fixed inset-0 z-50 justify-center items-center w-full h-full bg-black/50"
        >
            <div class="relative p-4 w-full max-w-md max-h-full">
                <!-- Modal content -->
                <div class="relative bg-card border border-border rounded-base shadow-sm p-4 md:p-6">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between border-b border-border pb-4 md:pb-5">
                        <h3 class="text-lg font-medium text-heading">
                            Edit Kategori
                        </h3>
                        <button @click="openEditModal = false" type="button" class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form :action="Url" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <input type="hidden" name="buku_id" x-model="Id">
                        <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                            <div class="col-span-2">
                                <label for="kode_buku" class="block mb-2.5 text-sm font-medium text-heading">Kode Buku</label>
                                <input type="text" name="kode_buku" id="edit_kode_buku" x-model="edit.kodeBuku" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                @error('kode_buku')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="judul" class="block mb-2.5 text-sm font-medium text-heading">Judul</label>
                                <input type="text" name="judul" id="edit_judul" x-model="edit.judul" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                @error('judul')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="pengarang" class="block mb-2.5 text-sm font-medium text-heading">Pengarang</label>
                                <input type="text" name="pengarang" id="edit_pengarang" x-model="edit.pengarang" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                @error('pengarang')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="penerbit" class="block mb-2.5 text-sm font-medium text-heading">Penerbit</label>
                                <input type="text" name="penerbit" id="edit_penerbit" x-model="edit.penerbit" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                @error('penerbit')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="tahun_terbit" class="block mb-2.5 text-sm font-medium text-heading">Tahun Terbit</label>
                                <input type="text" name="tahun_terbit" id="edit_tahun_terbit" x-model="edit.tahunTerbit" class="bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                @error('tahun_terbit')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="kategori" class="block mb-2.5 text-sm font-medium text-heading">Kategori</label>
                                <select name="kategori_id" id="edit_kategori" x-model="edit.kategori" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($kategoris as $kat)
                                        <option value="{{ $kat->id }}" {{ old('modal_type') === 'buku' && old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                            {{ $kat->kode_kategori }} - {{ $kat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="lokasi_rak" class="block mb-2.5 text-sm font-medium text-heading">Lokasi Rak</label>
                                <select name="rak_id" id="edit_lokasi_rak" x-model="edit.lokasiRak" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                                    <option value="">Pilih Rak</option>
                                     @foreach($raks as $rak)
                                        <option value="{{ $rak->id }}" {{ old('modal_type') === 'buku' && old('rak_id') == $rak->id ? 'selected' : '' }}>
                                            {{ $rak->nama_rak }} - {{ $rak->posisi_baris }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lokasi_rak')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                                <div class="col-span-2">
                                    <label for="kondisi" class="block mb-2.5 text-sm font-medium text-heading">Kondisi</label>
                                    <select name="kondisi" id="kondisi" x-model="edit.kondisi" class="block w-full px-3 py-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                                        <option selected>Pilih Kondisi</option>
                                        <option value="Baik">Baik</option>
                                        <option value="Rusak Ringan">Rusak Ringan</option>
                                        <option value="Rusak Berat">Rusak Berat</option>
                                    </select>
                                    @error('kondisi')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-span-2">
                                    <label for="edit_cover_buku" class="block mb-2.5 text-sm font-medium text-heading">Ganti Cover Buku (Opsional)</label>
                                    <input type="file" name="cover_buku" id="edit_cover_buku" accept="image/*" class="block w-full text-sm text-body border border-border rounded-base cursor-pointer bg-card p-2">
                                    @error('cover_buku')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        <div class="flex items-center justify-end space-x-2 border-t border-border pt-4 md:pt-6">
                            <button @click="openEditModal = false" type="button" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
                            <button type="submit" class="inline-flex items-center  text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Hapus -->
        <div
            x-show="openHapusModal"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="openHapusModal = false"
            @click.self="openHapusModal = false"
            id="hapus-buku-modal"
            tabindex="-1"
            :aria-hidden="!openHapusModal"
            class="flex overflow-y-auto overflow-x-hidden fixed inset-0 z-50 justify-center items-center w-full h-full bg-black/50"
        >
            <div class="relative p-4 w-full max-w-md max-h-full">
                <div class="relative bg-card border border-border rounded-base shadow-sm p-4 md:p-6">
                        <button @click="openHapusModal = false" type="button" class="absolute top-3 end-2.5 text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center" data-modal-hide="popup-modal">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    <div class="p-4 md:p-5 text-center">
                        <svg class="mx-auto mb-4 text-fg-disabled w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 13V8m0 8h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        <h3 class="mb-6 text-body">Yakin ingin menghapus?</h3>
                        <div class="flex items-center space-x-4 justify-center">
                        <form :action="Url" method="POST" enctype="multipart/form-data">
                            @csrf @method('DELETE')
                            <button data-modal-hide="popup-modal" type="submit" class="text-white bg-danger box-border border border-transparent hover:bg-danger-strong focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                            Hapus
                            </button>
                            <button @click="openHapusModal = false" type="button" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Tambah E-Book --}}
        <div
            x-show="openTambahEbookModal"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="openTambahEbookModal = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        >
            <div @click.outside="openTambahEbookModal = false" class="w-full max-w-lg rounded-base bg-card border border-border shadow-lg p-6">
                <div class="flex items-center justify-between border-b border-border pb-3 mb-4">
                    <h3 class="text-lg font-semibold text-heading">Tambah E-Book</h3>
                    <button type="button" @click="openTambahEbookModal = false" class="text-body hover:text-heading">✕</button>
                </div>

                <form action="{{ route('buku.ebook.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tambah-ebook-kode" class="block mb-1.5 text-sm font-medium text-heading">Kode Buku</label>
                            <input type="text" id="tambah-ebook-kode" name="kode_buku" maxlength="20" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                        </div>
                        <div>
                            <label for="tambah-ebook-tahun" class="block mb-1.5 text-sm font-medium text-heading">Tahun Terbit</label>
                            <input type="number" id="tambah-ebook-tahun" name="tahun_terbit" min="1900" max="{{ date('Y') }}" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                        </div>
                    </div>

                    <div>
                        <label for="tambah-ebook-judul" class="block mb-1.5 text-sm font-medium text-heading">Judul</label>
                        <input type="text" id="tambah-ebook-judul" name="judul" maxlength="200" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tambah-ebook-pengarang" class="block mb-1.5 text-sm font-medium text-heading">Pengarang</label>
                            <input type="text" id="tambah-ebook-pengarang" name="pengarang" maxlength="100" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                        </div>
                        <div>
                            <label for="tambah-ebook-penerbit" class="block mb-1.5 text-sm font-medium text-heading">Penerbit</label>
                            <input type="text" id="tambah-ebook-penerbit" name="penerbit" maxlength="100" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                        </div>
                    </div>

                    <div>
                        <label for="tambah-ebook-kategori" class="block mb-1.5 text-sm font-medium text-heading">Kategori</label>
                        <select id="tambah-ebook-kategori" name="kategori_id" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tambah-ebook-file" class="block mb-1.5 text-sm font-medium text-heading">File E-Book (PDF, maks 20MB)</label>
                        <input type="file" id="tambah-ebook-file" name="file_ebook" accept=".pdf" required class="block w-full text-sm text-body border border-border rounded-base cursor-pointer bg-card p-2">
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="openTambahEbookModal = false" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading font-medium rounded-base text-sm px-4 py-2.5">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-base hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit E-Book --}}
        <div
            x-show="openEditEbookModal"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="openEditEbookModal = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        >
            <div @click.outside="openEditEbookModal = false" class="w-full max-w-lg rounded-base bg-card border border-border shadow-lg p-6">
                <div class="flex items-center justify-between border-b border-border pb-3 mb-4">
                    <h3 class="text-lg font-semibold text-heading">Edit E-Book</h3>
                    <button type="button" @click="openEditEbookModal = false" class="text-body hover:text-heading">✕</button>
                </div>

                <form :action="ebookUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit-ebook-kode" class="block mb-1.5 text-sm font-medium text-heading">Kode Buku</label>
                            <input type="text" id="edit-ebook-kode" name="kode_buku" maxlength="20" x-model="editEbook.kode_buku" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                        </div>
                        <div>
                            <label for="edit-ebook-tahun" class="block mb-1.5 text-sm font-medium text-heading">Tahun Terbit</label>
                            <input type="number" id="edit-ebook-tahun" name="tahun_terbit" min="1900" max="{{ date('Y') }}" x-model="editEbook.tahun_terbit" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                        </div>
                    </div>

                    <div>
                        <label for="edit-ebook-judul" class="block mb-1.5 text-sm font-medium text-heading">Judul</label>
                        <input type="text" id="edit-ebook-judul" name="judul" maxlength="200" x-model="editEbook.judul" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit-ebook-pengarang" class="block mb-1.5 text-sm font-medium text-heading">Pengarang</label>
                            <input type="text" id="edit-ebook-pengarang" name="pengarang" maxlength="100" x-model="editEbook.pengarang" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                        </div>
                        <div>
                            <label for="edit-ebook-penerbit" class="block mb-1.5 text-sm font-medium text-heading">Penerbit</label>
                            <input type="text" id="edit-ebook-penerbit" name="penerbit" maxlength="100" x-model="editEbook.penerbit" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                        </div>
                    </div>

                    <div>
                        <label for="edit-ebook-kategori" class="block mb-1.5 text-sm font-medium text-heading">Kategori</label>
                        <select id="edit-ebook-kategori" name="kategori_id" x-model="editEbook.kategori_id" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="edit-ebook-file" class="block mb-1.5 text-sm font-medium text-heading">Ganti File E-Book (Opsional, PDF maks 20MB)</label>
                        <input type="file" id="edit-ebook-file" name="file_ebook" accept=".pdf" class="block w-full text-sm text-body border border-border rounded-base cursor-pointer bg-card p-2">
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="openEditEbookModal = false" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading font-medium rounded-base text-sm px-4 py-2.5">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-base hover:bg-blue-700">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Hapus E-Book --}}
        <div
            x-show="openHapusEbookModal"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="openHapusEbookModal = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        >
            <div @click.outside="openHapusEbookModal = false" class="w-full max-w-md rounded-base bg-card border border-border shadow-lg p-6 text-center">
                <svg class="mx-auto mb-4 text-fg-disabled w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 13V8m0 8h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <h3 class="mb-6 text-body">Yakin ingin menghapus e-book ini?</h3>
                <form :action="ebookUrl" method="POST" class="flex items-center space-x-4 justify-center">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-white bg-danger box-border border border-transparent hover:bg-danger-strong focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                        Hapus
                    </button>
                    <button @click="openHapusEbookModal = false" type="button" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                        Batal
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
