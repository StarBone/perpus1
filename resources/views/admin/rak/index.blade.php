<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Lokasi Rek') }}
        </h2>
    </x-slot>

    <section x-data="{
        openModal: {{ $errors->any() && old('_method') !== 'PUT' ? 'true' : 'false' }},
        openEditModal: {{ $errors->any() && old('_method') === 'PUT' && old('rak_id') ? 'true' : 'false' }},
        openHapusModal: {{ $errors->any() && old('_method') === 'PUT' && old('rak_id') ? 'true' : 'false' }},
        Url: @js(old('_method') === 'PUT' && old('rak_id') ? route('rak.update', old('rak_id')) : ''),
        Id: @js(old('_method') === 'PUT' ? old('rak_id', '') : ''),
        editNama: @js(old('_method') === 'PUT' ? old('nama_rak', '') : ''),
        editPosisi: @js(old('_method') === 'PUT' ? old('posisi_baris', '') : ''),
        editKeterangan: @js(old('_method') === 'PUT' ? old('keterangan', '') : ''),
    }" class="flex flex-col">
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
            <div class="flex items-center justify-between flex-column md:flex-row flex-wrap space-y-4 md:space-y-0 p-4">
                <div>
                    <button @click="openModal = true" class="text-body bg-card box-border border border-border hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
                        Tambah Rak
                    </button>
                </div>
                <form action="{{ route('rak.index') }}" method="GET">
                    <label for="input-group-1" class="sr-only">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" id="input-group-1" class="block w-full max-w-96 ps-9 pe-14 py-2 bg-card border border-border text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Search">
                        <div class="absolute inset-y-0 end-0 flex items-center pe-2 pointer-events-none">
                            <kbd class="px-2 py-0.5 text-xs font-semibold text-heading bg-card border border-default-medium rounded-base">Enter</kbd>
                        </div>
                    </div>
                </form>
            </div>
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-card border-b rounded-base border-border">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">
                            No
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Nama Rak
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Posisi Baris
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Keterangan
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                    <tr class="bg-card border-b border-border hover:bg-zinc-100 dark:hover:bg-zinc-800">
                        <td class="px-6 py-4">
                            {{ $data->firstItem() + $loop->index }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->nama_rak }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->posisi_baris }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->keterangan }}
                        </td>
                        <td class="px-6 py-4 flex items-center gap-3">
                            <button
                                type="button"
                                @click="openEditModal = true;
                                Url = @js(route('rak.update', $item));
                                Id = @js($item->getKey());
                                editNama = @js(old('_method') === 'PUT' && old('rak_id') == $item->getKey() ? old('nama_rak', $item->nama_rak) : $item->nama_rak);
                                editPosisi = @js(old('_method') === 'PUT' && old('rak_id') == $item->getKey() ? old('posisi_baris', $item->posisi_baris) : $item->posisi_baris);"
                                editKeterangan = @js(old('_method') === 'PUT' && old('rak_id') == $item->getKey() ? old('keterangan', $item->keterangan) : $item->keterangan);"
                                class="text-blue-600 hover:underline font-bold text-xs cursor-pointer"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                @click="openHapusModal = true;
                                Url = @js(route('rak.destroy', $item));
                                Id = @js($item->getKey());"
                                class="text-rose-600 hover:underline font-bold text-xs cursor-pointer"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada data rak buku.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $data->links() }}
            </div>
        </div>

        <!-- Modal Tambah -->
        <div
            x-show="openModal"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="openModal = false"
            @click.self="openModal = false"
            id="tambah-rak-modal"
            tabindex="-1"
            :aria-hidden="!openModal"
            class="flex overflow-y-auto overflow-x-hidden fixed inset-0 z-50 justify-center items-center w-full h-full bg-black/50"
        >
            <div class="relative p-4 w-full max-w-md max-h-full">
                <!-- Modal content -->
                <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                        <h3 class="text-lg font-medium text-heading">
                            Tambah Rak
                        </h3>
                        <button @click="openModal = false" type="button" class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form action={{ route('rak.store') }} method="POST">
                        @csrf
                        <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                            <div class="col-span-2">
                                <label for="name" class="block mb-2.5 text-sm font-medium text-heading">Nama Rek</label>
                                <input type="text" name="nama_rak" id="nama_rak" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                @error('nama_rak')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="name" class="block mb-2.5 text-sm font-medium text-heading">Posisi Baris</label>
                                <input type="text" name="posisi_baris" id="posisi_baris" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                @error('posisi_baris')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="name" class="block mb-2.5 text-sm font-medium text-heading">Keterangan</label>
                                <input type="text" name="keterangan" id="keterangan" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body">
                                @error('keterangan')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="flex items-center justify-end space-x-2 border-t border-default pt-4 md:pt-6">
                            <button @click="openModal = false" type="button" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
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
            id="edit-rak-modal"
            tabindex="-1"
            :aria-hidden="!openEditModal"
            class="flex overflow-y-auto overflow-x-hidden fixed inset-0 z-50 justify-center items-center w-full h-full bg-black/50"
        >
            <div class="relative p-4 w-full max-w-md max-h-full">
                <!-- Modal content -->
                <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                        <h3 class="text-lg font-medium text-heading">
                            Edit Rak
                        </h3>
                        <button @click="openEditModal = false" type="button" class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form :action="Url" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="rak_id" x-model="Id">
                        <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                            <div class="col-span-2">
                                <label for="nama_rak" class="block mb-2.5 text-sm font-medium text-heading">Nama Rek</label>
                                <input type="text" name="nama_rak" id="nama_rak" x-model="editNama" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                @error('nama_rak')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="posisi_baris" class="block mb-2.5 text-sm font-medium text-heading">Posisi Baris</label>
                                <input type="text" name="posisi_baris" id="posisi_baris" x-model="editPosisi" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" required>
                                @error('posisi_baris')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="keterangan" class="block mb-2.5 text-sm font-medium text-heading">Keterangan</label>
                                <input type="text" name="keterangan" id="keterangan" x-modal="editKeterangan" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body">
                                @error('keterangan')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="flex items-center justify-end space-x-2 border-t border-default pt-4 md:pt-6">
                            <button @click="openEditModal = false" type="button" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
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
            id="hapus-rak-modal"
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
                        <form :action="Url" method="POST">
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
    </section>
</x-app-layout>
