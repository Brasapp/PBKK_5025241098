<?php

namespace Tests\Feature;

use App\Database\Seeds\DatabaseSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class LandingPageTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = DatabaseSeeder::class;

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

        $r = $this->get('products', ['category' => 'kecantikan']);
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

    public function testOutOfStockProductIsLabelled(): void
    {
        $this->get('products', ['category' => 'rumah-tangga'])->assertSee('Stok habis');
    }
}
