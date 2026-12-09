<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/** Latihan 2 — Toko Online: pengelolaan (CRUD) data produk. */
class Produk extends BaseController
{
    private ProdukModel $model;

    public function __construct()
    {
        $this->model = new ProdukModel();
    }

    public function index(): string
    {
        return view('toko/produk/index', [
            'title'  => 'Kelola Produk',
            'produk' => $this->model->orderBy('nama')->findAll(),
        ]);
    }

    public function create(): string
    {
        return view('toko/produk/form', ['title' => 'Tambah Produk', 'p' => null]);
    }

    public function store(): RedirectResponse
    {
        if (! $this->model->insert($this->formData())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/toko/kelola')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        return view('toko/produk/form', ['title' => 'Ubah Produk', 'p' => $this->findOr404($id)]);
    }

    public function update(int $id): RedirectResponse
    {
        $this->findOr404($id);
        if (! $this->model->update($id, $this->formData())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/toko/kelola')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $p = $this->findOr404($id);
        $this->model->delete($id);

        return redirect()->to('/toko/kelola')->with('success', "Produk {$p['nama']} berhasil dihapus.");
    }

    private function formData(): array
    {
        $data = $this->request->getPost(['nama', 'kategori', 'harga', 'stok', 'deskripsi']);

        return array_map(static fn ($v) => is_string($v) ? trim($v) : $v, $data);
    }

    private function findOr404(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound("Produk dengan ID {$id} tidak ditemukan.");
    }
}
