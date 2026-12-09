<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Shop extends BaseController
{
    public function index(): string
    {
        $category = $this->request->getGet('category');
        $category = is_string($category) ? $category : null;

        return view('shop/index', [
            'title'      => 'Semua Produk — ShopEase',
            'categories' => (new CategoryModel())->withProductCount(),
            'products'   => (new ProductModel())->byCategorySlug($category),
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
