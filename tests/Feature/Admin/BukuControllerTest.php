<?php

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;

it('renders books with their categories', function () {
    $kategori = Kategori::create([
        'kode_kategori' => 'FIK',
        'nama_kategori' => 'Fiksi',
    ]);

    Buku::create([
        'kode_buku' => 'BK-001',
        'judul' => 'Petualangan Senja',
        'pengarang' => 'Ayu Penulis',
        'penerbit' => 'Pustaka',
        'tahun_terbit' => 2024,
        'kategori_id' => $kategori->id,
        'jumlah_stok' => 3,
        'kondisi' => 'Baik',
    ]);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get(route('buku'))
        ->assertOk()
        ->assertSee('Petualangan Senja')
        ->assertSee('Ayu Penulis')
        ->assertSee('Fiksi')
        ->assertDontSee('<th scope="col" class="px-6 py-3 font-medium">Lokasi Rak</th>', false);
});

it('filters books by their title', function () {
    $kategori = Kategori::create([
        'kode_kategori' => 'FIK',
        'nama_kategori' => 'Fiksi',
    ]);

    foreach (['Petualangan Senja', 'Panduan Memasak'] as $index => $judul) {
        Buku::create([
            'kode_buku' => 'BK-00'.($index + 1),
            'judul' => $judul,
            'pengarang' => 'Ayu Penulis',
            'penerbit' => 'Pustaka',
            'tahun_terbit' => 2024,
            'kategori_id' => $kategori->id,
            'jumlah_stok' => 3,
            'kondisi' => 'Baik',
        ]);
    }

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get(route('buku', ['search' => 'Petualangan']))
        ->assertOk()
        ->assertSee('Petualangan Senja')
        ->assertDontSee('Panduan Memasak');
});
