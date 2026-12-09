<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Latihan 2 — Toko Online: halaman katalog untuk pembeli. */
class Toko extends BaseController
{
    public function index(): string
    {
        $q        = (string) $this->request->getGet('q');
        $kategori = (string) $this->request->getGet('kategori');

        return view('toko/index', [
            'title'    => 'Toko Online',
            'produk'   => (new ProdukModel())->search($q, $kategori),
            'q'        => $q,
            'kategori' => $kategori,
        ]);
    }

    public function show(int $id): string
    {
        $produk = (new ProdukModel())->find($id)
            ?? throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');

        return view('toko/show', ['title' => $produk['nama'], 'p' => $produk]);
    }
}
