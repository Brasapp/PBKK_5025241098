<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $products = new ProductModel();

        return view('admin/dashboard', [
            'title'       => 'Dashboard Admin — ShopEase',
            'stats'       => [
                'products'   => $products->countAllResults(),
                'categories' => (new CategoryModel())->countAllResults(),
                'outOfStock' => $products->where('stock', 0)->countAllResults(),
                'customers'  => (new UserModel())->where('role', 'customer')->countAllResults(),
            ],
            'latest'      => $products->catalog()->orderBy('products.created_at', 'DESC')->orderBy('products.id', 'DESC')->findAll(5),
        ]);
    }
}
