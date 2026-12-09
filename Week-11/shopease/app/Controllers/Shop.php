<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Shop extends BaseController
{
    public function index(): string
    {
        $model    = new ProductModel();
        $category = $this->request->getGet('category');

        return view('shop/index', [
            'title'      => 'Semua Produk — ShopEase',
            'categories' => $model->categories(),
            'products'   => $model->byCategory(is_string($category) ? $category : null),
            'active'     => $category,
        ]);
    }

    public function show(string $slug): string
    {
        $product = (new ProductModel())->findBySlug($slug)
            ?? throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');

        return view('shop/show', ['title' => $product['name'] . ' — ShopEase', 'p' => $product]);
    }
}
