<?php

namespace Tests\Feature;

use App\Models\ProductModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class LandingPageTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testRootLoadsLandingPage(): void
    {
        $r = $this->get('/');
        $r->assertOK();
        $r->assertSee('Belanja Mudah');
        $r->assertSee('Kategori Populer');
        $r->assertSee('Produk Unggulan');
        $r->assertSee('TWS Earbuds Pro');
        $r->assertSee('Rp 349.000');
        $r->assertSee('css/shopease.css');
    }

    public function testProductsPageAndCategoryFilter(): void
    {
        $r = $this->get('products');
        $r->assertOK();
        $r->assertSee('Rak Dinding Minimalis');

        $r = $this->get('products', ['category' => 'beauty']);
        $r->assertSee('Set Skincare Glow');
        $r->assertDontSee('Rak Dinding Minimalis');

        // kategori tak dikenal → tampilkan semua, bukan error
        $this->get('products', ['category' => 'xyz'])->assertOK();
    }

    public function testProductDetailAndAbout(): void
    {
        $r = $this->get('products/smartwatch-fit-2');
        $r->assertOK();
        $r->assertSee('Smartwatch Fit 2');
        $this->get('about')->assertOK();
    }

    public function testUnknownUrlsShowShopEase404(): void
    {
        foreach (['halaman-tidak-ada', 'products/produk-tidak-ada'] as $url) {
            $r = $this->get($url);
            $r->assertStatus(404);
            $r->assertSee('Halaman Tidak Ditemukan');
        }
    }

    public function testModelHandlesUnknownInput(): void
    {
        $model = new ProductModel();
        $this->assertNull($model->findBySlug('tidak-ada'));
        $this->assertCount(count($model->all()), $model->byCategory(null));
        $this->assertSame(6, array_sum(array_column($model->categories(), 'count')));
    }
}
