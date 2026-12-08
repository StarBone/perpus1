<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $searchEbook = $request->query('search_ebook');

        $data = Buku::query()
            ->with(['kategori', 'rak'])
            ->whereNull('file_ebook')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('kode_buku', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%")
                        ->orWhere('pengarang', 'like', "%{$search}%")
                        ->orWhere('penerbit', 'like', "%{$search}%")
                        ->orWhereHas('kategori', function ($query) use ($search) {
                            $query->where('nama_kategori', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'buku_page')
            ->withQueryString();

        $ebooks = Buku::query()
            ->with(['kategori'])
            ->whereNotNull('file_ebook')
            ->when($searchEbook, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('kode_buku', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%")
                        ->orWhere('pengarang', 'like', "%{$search}%")
                        ->orWhere('penerbit', 'like', "%{$search}%")
                        ->orWhereHas('kategori', function ($query) use ($search) {
                            $query->where('nama_kategori', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'ebook_page')
            ->withQueryString();

        $kategoris = Kategori::query()->orderBy('nama_kategori')->get();
        $raks = Rak::query()->orderBy('nama_rak')->get();

        return view('admin.buku.index', compact('data', 'ebooks', 'kategoris', 'raks'));
    }

    public function store(Request $request, Buku $buku) {
        $validate = $request->validate([
            'kode_buku'     => ['required', 'string', 'max:50'],
            'judul' => ['required', 'string', 'max:50'],
            'pengarang'   => ['nullable', 'string'],
            'penerbit'   => ['nullable', 'string'],
            'tahun_terbit'   => ['nullable', 'string'],
            'kategori_id'  => ['required', 'exists:kategoris,id'],
            'rak_id'       => ['nullable', 'exists:raks,id'],
            'jumlah_stok'   => ['nullable', 'string'],
            'kondisi'   => ['nullable', 'string'],
            'cover_buku'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'file_ebook'   => ['nullable', 'string']
        ]);

        if ($request->hasFile('cover_buku')) {
            $validate['cover_buku'] = $request->file('cover_buku')->store('covers', 'public');
        }

        Buku::create($validate);

        return back()->with('success', 'Buku berhasil ditambahkan.');
    }

    public function update(Request $request, Buku $buku) {
        $validate = $request->validate([
            'kode_buku'     => ['required', 'string', 'max:50'],
            'judul' => ['required', 'string', 'max:50'],
            'pengarang'   => ['nullable', 'string'],
            'penerbit'   => ['nullable', 'string'],
            'tahun_terbit'   => ['nullable', 'string'],
            'kategori_id'  => ['required', 'exists:kategoris,id'],
            'rak_id'       => ['nullable', 'exists:raks,id'],
            'jumlah_stok'   => ['nullable', 'string'],
            'kondisi'   => ['nullable', 'string'],
            'cover_buku'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'file_ebook'   => ['nullable', 'string']
        ]);

        if ($request->hasFile('cover_buku')) {
            if ($buku->cover_buku) {
                Storage::disk('public')->delete($buku->cover_buku);
            }
            $validate['cover_buku'] = $request->file('cover_buku')->store('covers', 'public');
        } else {
            unset($validate['cover_buku']);
        }

        $buku->update($validate);

        return back()->with('success', 'Data berhasil diupdate');
    }

        public function destroy(Buku $buku)
    {
        if ($buku->cover_buku) {
            Storage::disk('public')->delete($buku->cover_buku);
        }

        $buku->delete();

        return back()->with('success', 'Rak buku berhasil dihapus.');
    }

    public function storeEbook(Request $request)
    {
        $validated = $request->validate([
            'kode_buku' => ['required', 'string', 'max:20', 'unique:bukus,kode_buku'],
            'judul' => ['required', 'string', 'max:200'],
            'pengarang' => ['required', 'string', 'max:100'],
            'penerbit' => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['required', 'digits:4', 'integer', 'min:1900', 'max:' . date('Y')],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'file_ebook' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $validated['file_ebook'] = $request->file('file_ebook')->store('ebooks', 'public');
        $validated['jumlah_stok'] = 0;
        $validated['kondisi'] = 'Baik';

        Buku::create($validated);

        return back()->with('success', 'E-Book berhasil ditambahkan.');
    }

    public function updateEbook(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'kode_buku' => ['required', 'string', 'max:20', Rule::unique('bukus', 'kode_buku')->ignore($buku->id)],
            'judul' => ['required', 'string', 'max:200'],
            'pengarang' => ['required', 'string', 'max:100'],
            'penerbit' => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['required', 'digits:4', 'integer', 'min:1900', 'max:' . date('Y')],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'file_ebook' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        if ($request->hasFile('file_ebook')) {
            if ($buku->file_ebook) {
                Storage::disk('public')->delete($buku->file_ebook);
            }
            $validated['file_ebook'] = $request->file('file_ebook')->store('ebooks', 'public');
        } else {
            unset($validated['file_ebook']);
        }

        $buku->update($validated);

        return back()->with('success', 'E-Book berhasil diperbarui.');
    }

    public function destroyEbook(Buku $buku)
    {
        if ($buku->file_ebook) {
            Storage::disk('public')->delete($buku->file_ebook);
        }

        $buku->delete();

        return back()->with('success', 'E-Book berhasil dihapus.');
    }
}
