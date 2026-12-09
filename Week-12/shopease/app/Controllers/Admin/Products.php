<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Products extends BaseController
{
    private ProductModel $model;

    public function __construct()
    {
        $this->model = new ProductModel();
    }

    public function index(): string
    {
        $q          = trim((string) $this->request->getGet('q'));
        $categoryId = (int) $this->request->getGet('category');

        $this->model->catalog();
        if ($q !== '') {
            $this->model->like('products.name', $q);
        }
        if ($categoryId > 0) {
            $this->model->where('products.category_id', $categoryId);
        }

        return view('admin/products/index', [
            'title'      => 'Produk — Admin ShopEase',
            'products'   => $this->model->orderBy('products.name')->paginate(10),
            'pager'      => $this->model->pager,
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'q'          => $q,
            'categoryId' => $categoryId,
        ]);
    }

    public function new(): string
    {
        return $this->form('Tambah Produk', null);
    }

    public function create(): RedirectResponse
    {
        if (! $this->model->insert($this->input())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        return $this->form('Ubah Produk', $this->findOr404($id));
    }

    public function update(int $id): RedirectResponse
    {
        $this->findOr404($id);
        if (! $this->model->update($id, ['id' => $id] + $this->input())) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $product = $this->findOr404($id);
        $this->model->delete($id);

        return redirect()->route('admin.products')->with('success', "Produk \"{$product['name']}\" berhasil dihapus.");
    }

    private function form(string $title, ?array $product): string
    {
        return view('admin/products/form', [
            'title'      => $title,
            'product'    => $product,
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
        ]);
    }

    private function input(): array
    {
        $data = array_map(
            static fn ($v) => trim((string) $v),
            $this->request->getPost(['category_id', 'name', 'description', 'price', 'old_price', 'stock'])
        );
        $data['is_featured'] = $this->request->getPost('is_featured') ? '1' : '0';

        return $data;
    }

    private function findOr404(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound("Produk #{$id} tidak ditemukan.");
    }
}
