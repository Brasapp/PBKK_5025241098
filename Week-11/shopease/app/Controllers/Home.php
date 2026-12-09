<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $model = new ProductModel();

        return view('home/index', [
            'title'        => 'ShopEase — Belanja Mudah, Harga Ramah',
            'categories'   => $model->categories(),
            'featured'     => $model->featured(),
            'testimonials' => $model->testimonials(),
        ]);
    }
}
