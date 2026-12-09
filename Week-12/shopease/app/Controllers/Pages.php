<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function about(): string
    {
        return view('pages/about', ['title' => 'Tentang Kami — ShopEase']);
    }

    /** Dipanggil lewat $routes->set404Override() untuk URL yang tidak dikenal. */
    public function notFound(): string
    {
        $this->response->setStatusCode(404);

        return view('pages/404', ['title' => 'Halaman Tidak Ditemukan — ShopEase']);
    }
}
