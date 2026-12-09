<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    private const TESTIMONIALS = [
        ['name' => 'Rina, Surabaya', 'text' => 'Pengiriman cepat dan produknya sesuai foto. Belanja jadi gampang!'],
        ['name' => 'Dimas, Malang', 'text' => 'Banyak promo menarik, harga bersaing. Sudah langganan dari awal.'],
        ['name' => 'Ayu, Sidoarjo', 'text' => 'CS ramah dan proses retur mudah. Recommended!'],
    ];

    public function index(): string
    {
        return view('home/index', [
            'title'        => 'ShopEase — Belanja Mudah, Harga Ramah',
            'categories'   => (new CategoryModel())->withProductCount(),
            'featured'     => (new ProductModel())->featured(),
            'testimonials' => self::TESTIMONIALS,
        ]);
    }
}
