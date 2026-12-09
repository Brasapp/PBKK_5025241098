<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Categories extends BaseController
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function index(): string
    {
        return view('admin/categories/index', [
            'title'      => 'Kategori — Admin ShopEase',
            'categories' => $this->model->withProductCount(),
        ]);
    }

    public function new(): string
    {
        return view('admin/categories/form', ['title' => 'Tambah Kategori', 'category' => null]);
    }

    public function create(): RedirectResponse
    {
        if (! $this->model->insert($this->input())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        return view('admin/categories/form', ['title' => 'Ubah Kategori', 'category' => $this->findOr404($id)]);
    }

    public function update(int $id): RedirectResponse
    {
        $this->findOr404($id);
        if (! $this->model->update($id, ['id' => $id] + $this->input())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $category = $this->findOr404($id);
        if ($this->model->hasProducts($id)) {
            return redirect()->route('admin.categories')
                ->with('error', "Kategori \"{$category['name']}\" masih dipakai oleh produk. Pindahkan atau hapus produknya terlebih dahulu.");
        }
        $this->model->delete($id);

        return redirect()->route('admin.categories')->with('success', "Kategori \"{$category['name']}\" berhasil dihapus.");
    }

    private function input(): array
    {
        return array_map('trim', array_map('strval', $this->request->getPost(['name', 'icon', 'description'])));
    }

    private function findOr404(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound("Kategori #{$id} tidak ditemukan.");
    }
}
