<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pengunjung') }}
        </h2>
    </x-slot>

    <section x-data="{
        siswaUrl: '',
        guruUrl: '',
        openTambahSiswaModal: false,
        openEditSiswaModal: false,
        openHapusSiswaModal: false,
        openTambahGuruModal: false,
        openEditGuruModal: false,
        openHapusGuruModal: false,
        editSiswa: {
            nisn: '',
            nama_siswa: '',
            kelas: '',
            jenis_kelamin: ''
        },
        editGuru: {
            nip: '',
            nama_guru: '',
            jabatan: ''
        }
    }" class="flex flex-col gap-6">
        @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition class="flex sm:items-center p-4 text-sm text-fg-success-strong rounded-base bg-success-soft" role="alert">
            <svg class="w-4 h-4 shrink-0 mt-0.5 md:mt-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            <span class="sr-only">Info</span>
            <div class="ms-2 text-sm">
                {{ session('success') }}
            </div>
            <button type="button" @click="show = false" class="ms-auto -mx-1.5 -my-1.5 rounded focus:ring-2 focus:ring-success-medium p-1.5 hover:bg-success-medium inline-flex items-center justify-center h-8 w-8 shrink-0" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
            </button>
        </div>
        @endif

        @if ($errors->any())
        <div x-data="{ show: true }" x-show="show" x-transition class="flex sm:items-start p-4 text-sm text-red-700 dark:text-red-400 rounded-base bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-900" role="alert">
            <svg class="w-4 h-4 shrink-0 mt-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            <div class="ms-2 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" @click="show = false" class="ms-auto -mx-1.5 -my-1.5 rounded p-1.5 inline-flex items-center justify-center h-8 w-8 shrink-0" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
            </button>
        </div>
        @endif

        <div class="inline-flex items-center justify-center w-full">
            <hr class="w-64 h-px my-8 bg-neutral-quaternary border-0">
            <span class="absolute px-3 font-medium text-heading -translate-x-1/2 bg-neutral-primary left-1/2">Tabel Siswa</span>
        </div>
        {{-- Tabel Siswa --}}
        <div class="relative overflow-x-auto bg-card shadow-xs rounded-base border border-border">
            <div class="flex items-center justify-between flex-wrap gap-4 p-4">
                <div class="flex items-center gap-3">
                    <button @click="openTambahSiswaModal = true" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
                        Tambah Siswa
                    </button>
                </div>
                <form action="{{ route('pengunjung.index') }}" method="GET">
                    @if (request('search_guru'))
                        <input type="hidden" name="search_guru" value="{{ request('search_guru') }}">
                    @endif
                    <label for="search-siswa" class="sr-only">Cari siswa</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                        </div>
                        <input type="text" name="search_siswa" value="{{ request('search_siswa') }}" id="search-siswa" class="block w-full max-w-96 ps-9 pe-14 py-2 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Cari siswa">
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
                        <th scope="col" class="px-6 py-3 font-medium">NISN</th>
                        <th scope="col" class="px-6 py-3 font-medium">Nama Siswa</th>
                        <th scope="col" class="px-6 py-3 font-medium">Kelas</th>
                        <th scope="col" class="px-6 py-3 font-medium">Jenis Kelamin</th>
                        <th scope="col" class="px-6 py-3 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswas as $item)
                    <tr class="bg-card border-b border-border hover:bg-zinc-100 dark:hover:bg-zinc-800">
                        <td class="px-6 py-4">{{ $siswas->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4">{{ $item->nisn ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $item->nama_siswa }}</td>
                        <td class="px-6 py-4">{{ $item->kelas }}</td>
                        <td class="px-6 py-4">{{ $item->jenis_kelamin }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-3">
                                <button
                                    type="button"
                                    @click="
                                        siswaUrl = @js(route('pengunjung.siswa.update', $item));
                                        editSiswa = {
                                            nisn: @js($item->nisn ?? ''),
                                            nama_siswa: @js($item->nama_siswa),
                                            kelas: @js($item->kelas),
                                            jenis_kelamin: @js($item->jenis_kelamin)
                                        };
                                        openEditSiswaModal = true;
                                    "
                                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300"
                                    title="Edit Siswa"
                                >
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    @click="
                                        siswaUrl = @js(route('pengunjung.siswa.destroy', $item));
                                        openHapusSiswaModal = true;
                                    "
                                    class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300"
                                    title="Hapus Siswa"
                                >
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-body">
                            Data siswa belum tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($siswas->hasPages())
            <div class="p-4 border-t border-border">
                {{ $siswas->links() }}
            </div>
            @endif
        </div>

        <div class="inline-flex items-center justify-center w-full">
            <hr class="w-64 h-px my-8 bg-neutral-quaternary border-0">
            <span class="absolute px-3 font-medium text-heading -translate-x-1/2 bg-neutral-primary left-1/2">Tabel Guru</span>
        </div>

        {{-- Tabel Guru --}}
        <div class="relative overflow-x-auto bg-card shadow-xs rounded-base border border-border">
            <div class="flex items-center justify-between flex-wrap gap-4 p-4">
                <div class="flex items-center gap-3">
                    <button @click="openTambahGuruModal = true" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
                        Tambah Guru
                    </button>
                </div>
                <form action="{{ route('pengunjung.index') }}" method="GET">
                    @if (request('search_siswa'))
                        <input type="hidden" name="search_siswa" value="{{ request('search_siswa') }}">
                    @endif
                    <label for="search-guru" class="sr-only">Cari guru</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                        </div>
                        <input type="text" name="search_guru" value="{{ request('search_guru') }}" id="search-guru" class="block w-full max-w-96 ps-9 pe-14 py-2 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Cari guru">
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
                        <th scope="col" class="px-6 py-3 font-medium">NIP</th>
                        <th scope="col" class="px-6 py-3 font-medium">Nama Guru</th>
                        <th scope="col" class="px-6 py-3 font-medium">Jabatan</th>
                        <th scope="col" class="px-6 py-3 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gurus as $item)
                    <tr class="bg-card border-b border-border hover:bg-zinc-100 dark:hover:bg-zinc-800">
                        <td class="px-6 py-4">{{ $gurus->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4">{{ $item->nip ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $item->nama_guru }}</td>
                        <td class="px-6 py-4">{{ $item->jabatan }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-3">
                                <button
                                    type="button"
                                    @click="
                                        guruUrl = @js(route('pengunjung.guru.update', $item));
                                        editGuru = {
                                            nip: @js($item->nip ?? ''),
                                            nama_guru: @js($item->nama_guru),
                                            jabatan: @js($item->jabatan)
                                        };
                                        openEditGuruModal = true;
                                    "
                                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300"
                                    title="Edit Guru"
                                >
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    @click="
                                        guruUrl = @js(route('pengunjung.guru.destroy', $item));
                                        openHapusGuruModal = true;
                                    "
                                    class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300"
                                    title="Hapus Guru"
                                >
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-body">
                            Data guru belum tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($gurus->hasPages())
            <div class="p-4 border-t border-border">
                {{ $gurus->links() }}
            </div>
            @endif
        </div>

        {{-- Modal Tambah Siswa --}}
        <div
            x-show="openTambahSiswaModal"
            x-transition
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="openTambahSiswaModal = false"
        >
            <div @click.outside="openTambahSiswaModal = false" class="w-full max-w-lg rounded-base bg-card border border-border shadow-lg p-6">
                <div class="flex items-center justify-between border-b border-border pb-3 mb-4">
                    <h3 class="text-lg font-semibold text-heading">Tambah Siswa</h3>
                    <button type="button" @click="openTambahSiswaModal = false" class="text-body hover:text-heading">✕</button>
                </div>

                <form action="{{ route('pengunjung.siswa.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="tambah-nisn" class="block mb-1.5 text-sm font-medium text-heading">NISN</label>
                        <input type="text" id="tambah-nisn" name="nisn" maxlength="20" class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand" placeholder="Opsional">
                    </div>

                    <div>
                        <label for="tambah-nama-siswa" class="block mb-1.5 text-sm font-medium text-heading">Nama Siswa</label>
                        <input type="text" id="tambah-nama-siswa" name="nama_siswa" maxlength="100" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tambah-kelas" class="block mb-1.5 text-sm font-medium text-heading">Kelas</label>
                            <input type="text" id="tambah-kelas" name="kelas" maxlength="10" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand" placeholder="Contoh: 6A">
                        </div>

                        <div>
                            <label for="tambah-jk" class="block mb-1.5 text-sm font-medium text-heading">Jenis Kelamin</label>
                            <select id="tambah-jk" name="jenis_kelamin" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-Laki">Laki-Laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="openTambahSiswaModal = false" class="px-4 py-2 text-sm font-medium text-body bg-card border border-border rounded-base hover:bg-neutral-tertiary-medium">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-base hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Siswa --}}
        <div
            x-show="openEditSiswaModal"
            x-transition
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="openEditSiswaModal = false"
        >
            <div @click.outside="openEditSiswaModal = false" class="w-full max-w-lg rounded-base bg-card border border-border shadow-lg p-6">
                <div class="flex items-center justify-between border-b border-border pb-3 mb-4">
                    <h3 class="text-lg font-semibold text-heading">Edit Siswa</h3>
                    <button type="button" @click="openEditSiswaModal = false" class="text-body hover:text-heading">✕</button>
                </div>

                <form :action="siswaUrl" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="edit-nisn" class="block mb-1.5 text-sm font-medium text-heading">NISN</label>
                        <input type="text" id="edit-nisn" name="nisn" maxlength="20" x-model="editSiswa.nisn" class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                    </div>

                    <div>
                        <label for="edit-nama-siswa" class="block mb-1.5 text-sm font-medium text-heading">Nama Siswa</label>
                        <input type="text" id="edit-nama-siswa" name="nama_siswa" maxlength="100" x-model="editSiswa.nama_siswa" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit-kelas" class="block mb-1.5 text-sm font-medium text-heading">Kelas</label>
                            <input type="text" id="edit-kelas" name="kelas" maxlength="10" x-model="editSiswa.kelas" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                        </div>

                        <div>
                            <label for="edit-jk" class="block mb-1.5 text-sm font-medium text-heading">Jenis Kelamin</label>
                            <select id="edit-jk" name="jenis_kelamin" x-model="editSiswa.jenis_kelamin" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                                <option value="Laki-Laki">Laki-Laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="openEditSiswaModal = false" class="px-4 py-2 text-sm font-medium text-body bg-card border border-border rounded-base hover:bg-neutral-tertiary-medium">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-base hover:bg-blue-700">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Hapus Siswa --}}
        <div
            x-show="openHapusSiswaModal"
            x-transition
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="openHapusSiswaModal = false"
        >
            <div @click.outside="openHapusSiswaModal = false" class="w-full max-w-md rounded-base bg-card border border-border shadow-lg p-6">
                <div class="flex items-center justify-between border-b border-border pb-3 mb-4">
                    <h3 class="text-lg font-semibold text-heading">Hapus Siswa</h3>
                    <button type="button" @click="openHapusSiswaModal = false" class="text-body hover:text-heading">✕</button>
                </div>

                <p class="text-sm text-body mb-6">
                    Apakah Anda yakin ingin menghapus data siswa ini?
                </p>

                <form :action="siswaUrl" method="POST" class="flex justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="openHapusSiswaModal = false" class="px-4 py-2 text-sm font-medium text-body bg-card border border-border rounded-base hover:bg-neutral-tertiary-medium">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-base hover:bg-red-700">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        {{-- Modal Tambah Guru --}}
        <div
            x-show="openTambahGuruModal"
            x-transition
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="openTambahGuruModal = false"
        >
            <div @click.outside="openTambahGuruModal = false" class="w-full max-w-lg rounded-base bg-card border border-border shadow-lg p-6">
                <div class="flex items-center justify-between border-b border-border pb-3 mb-4">
                    <h3 class="text-lg font-semibold text-heading">Tambah Guru</h3>
                    <button type="button" @click="openTambahGuruModal = false" class="text-body hover:text-heading">✕</button>
                </div>

                <form action="{{ route('pengunjung.guru.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="tambah-nip" class="block mb-1.5 text-sm font-medium text-heading">NIP</label>
                        <input type="text" id="tambah-nip" name="nip" maxlength="30" class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand" placeholder="Opsional">
                    </div>

                    <div>
                        <label for="tambah-nama-guru" class="block mb-1.5 text-sm font-medium text-heading">Nama Guru</label>
                        <input type="text" id="tambah-nama-guru" name="nama_guru" maxlength="100" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                    </div>

                    <div>
                        <label for="tambah-jabatan" class="block mb-1.5 text-sm font-medium text-heading">Jabatan</label>
                        <input type="text" id="tambah-jabatan" name="jabatan" maxlength="50" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand" placeholder="Contoh: Guru Kelas">
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="openTambahGuruModal = false" class="px-4 py-2 text-sm font-medium text-body bg-card border border-border rounded-base hover:bg-neutral-tertiary-medium">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-base hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Guru --}}
        <div
            x-show="openEditGuruModal"
            x-transition
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="openEditGuruModal = false"
        >
            <div @click.outside="openEditGuruModal = false" class="w-full max-w-lg rounded-base bg-card border border-border shadow-lg p-6">
                <div class="flex items-center justify-between border-b border-border pb-3 mb-4">
                    <h3 class="text-lg font-semibold text-heading">Edit Guru</h3>
                    <button type="button" @click="openEditGuruModal = false" class="text-body hover:text-heading">✕</button>
                </div>

                <form :action="guruUrl" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="edit-nip" class="block mb-1.5 text-sm font-medium text-heading">NIP</label>
                        <input type="text" id="edit-nip" name="nip" maxlength="30" x-model="editGuru.nip" class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                    </div>

                    <div>
                        <label for="edit-nama-guru" class="block mb-1.5 text-sm font-medium text-heading">Nama Guru</label>
                        <input type="text" id="edit-nama-guru" name="nama_guru" maxlength="100" x-model="editGuru.nama_guru" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                    </div>

                    <div>
                        <label for="edit-jabatan" class="block mb-1.5 text-sm font-medium text-heading">Jabatan</label>
                        <input type="text" id="edit-jabatan" name="jabatan" maxlength="50" x-model="editGuru.jabatan" required class="block w-full p-2.5 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand">
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="openEditGuruModal = false" class="px-4 py-2 text-sm font-medium text-body bg-card border border-border rounded-base hover:bg-neutral-tertiary-medium">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-base hover:bg-blue-700">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Hapus Guru --}}
        <div
            x-show="openHapusGuruModal"
            x-transition
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="openHapusGuruModal = false"
        >
            <div @click.outside="openHapusGuruModal = false" class="w-full max-w-md rounded-base bg-card border border-border shadow-lg p-6">
                <div class="flex items-center justify-between border-b border-border pb-3 mb-4">
                    <h3 class="text-lg font-semibold text-heading">Hapus Guru</h3>
                    <button type="button" @click="openHapusGuruModal = false" class="text-body hover:text-heading">✕</button>
                </div>

                <p class="text-sm text-body mb-6">
                    Apakah Anda yakin ingin menghapus data guru ini?
                </p>

                <form :action="guruUrl" method="POST" class="flex justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="openHapusGuruModal = false" class="px-4 py-2 text-sm font-medium text-body bg-card border border-border rounded-base hover:bg-neutral-tertiary-medium">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-base hover:bg-red-700">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
