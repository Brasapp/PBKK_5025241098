<?php

namespace Tests\Feature;

use App\Database\Seeds\DatabaseSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * CRUD kategori & produk di area admin (database uji SQLite in-memory).
 *
 * @internal
 */
final class AdminCrudTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = DatabaseSeeder::class;

    private const ADMIN    = ['user' => ['id' => 1, 'name' => 'Admin ShopEase', 'email' => 'admin@shopease.id', 'role' => 'admin']];
    private const CUSTOMER = ['user' => ['id' => 2, 'name' => 'Budi Pelanggan', 'email' => 'budi@shopease.id', 'role' => 'customer']];

    protected function setUp(): void
    {
        parent::setUp();
        // CSRF tetap aktif di aplikasi; dimatikan hanya untuk pengujian otomatis
        config('Filters')->globals['before'] = array_values(array_diff(config('Filters')->globals['before'], ['csrf']));
    }

    private function asAdmin(): static
    {
        return $this->withSession(self::ADMIN);
    }

    private function categoryId(string $name): int
    {
        return (int) $this->grabFromDatabase('categories', 'id', ['name' => $name]);
    }

    public function testAdminAreaRequiresAdminRole(): void
    {
        $this->get('admin')->assertRedirectTo(url_to('login'));
        $this->withSession(self::CUSTOMER)->get('admin/products')->assertRedirectTo(url_to('home'));
        $this->withSession(self::CUSTOMER)->post('admin/products', ['name' => 'Hack'])->assertRedirectTo(url_to('home'));
        $this->dontSeeInDatabase('products', ['name' => 'Hack']);

        $r = $this->asAdmin()->get('admin');
        $r->assertStatus(200);
        $r->assertSee('Dashboard');
        $r->assertSee('Stok Habis');
    }

    public function testCategoryCrud(): void
    {
        $this->asAdmin()->post('admin/categories', ['name' => 'Olahraga', 'icon' => '', 'description' => 'Alat olahraga'])
            ->assertRedirectTo(url_to('admin.categories'));
        $this->seeInDatabase('categories', ['name' => 'Olahraga', 'slug' => 'olahraga', 'icon' => 'bi-tag']);

        $id = $this->categoryId('Olahraga');
        $this->asAdmin()->post("admin/categories/{$id}", ['name' => 'Olahraga & Outdoor', 'icon' => 'bi-bicycle', 'description' => ''])
            ->assertRedirectTo(url_to('admin.categories'));
        $this->seeInDatabase('categories', ['id' => $id, 'slug' => 'olahraga-outdoor', 'icon' => 'bi-bicycle']);

        $this->asAdmin()->post("admin/categories/{$id}/delete")->assertRedirectTo(url_to('admin.categories'));
        $this->dontSeeInDatabase('categories', ['id' => $id]);
    }

    public function testCategoryValidation(): void
    {
        $this->asAdmin()->post('admin/categories', ['name' => 'ab', 'icon' => '<script>', 'description' => '']);
        $this->assertSame(['name', 'icon'], array_keys(session('errors')));

        $this->asAdmin()->post('admin/categories', ['name' => 'Fashion', 'icon' => '', 'description' => '']);
        $this->assertSame('Nama kategori sudah ada.', session('errors')['name']);

        // ubah tanpa mengganti nama tidak boleh dianggap duplikat
        $id = $this->categoryId('Fashion');
        $this->asAdmin()->post("admin/categories/{$id}", ['name' => 'Fashion', 'icon' => 'bi-bag', 'description' => 'baru'])
            ->assertRedirectTo(url_to('admin.categories'));
    }

    public function testCategoryWithProductsCannotBeDeleted(): void
    {
        $id = $this->categoryId('Elektronik');
        $this->asAdmin()->post("admin/categories/{$id}/delete")->assertRedirectTo(url_to('admin.categories'));
        $this->assertStringContainsString('masih dipakai oleh produk', session('error'));
        $this->seeInDatabase('categories', ['id' => $id]);
    }

    public function testProductCrud(): void
    {
        $cat  = $this->categoryId('Elektronik');
        $data = ['category_id' => $cat, 'name' => 'Powerbank 20000mAh', 'price' => '250000', 'old_price' => '', 'stock' => '30', 'description' => 'Fast charging', 'is_featured' => '1'];

        $this->asAdmin()->post('admin/products', $data)->assertRedirectTo(url_to('admin.products'));
        $this->seeInDatabase('products', ['name' => 'Powerbank 20000mAh', 'slug' => 'powerbank-20000mah', 'old_price' => null, 'is_featured' => 1]);

        $id = (int) $this->grabFromDatabase('products', 'id', ['slug' => 'powerbank-20000mah']);
        unset($data['is_featured']); // checkbox tidak dicentang
        $this->asAdmin()->post("admin/products/{$id}", ['price' => '199000', 'old_price' => '250000'] + $data)
            ->assertRedirectTo(url_to('admin.products'));
        $this->seeInDatabase('products', ['id' => $id, 'price' => 199000, 'old_price' => 250000, 'is_featured' => 0]);

        // tampil di toko
        $this->get('products/powerbank-20000mah')->assertSee('Rp 199.000');

        $this->asAdmin()->post("admin/products/{$id}/delete")->assertRedirectTo(url_to('admin.products'));
        $this->dontSeeInDatabase('products', ['id' => $id]);
    }

    public function testProductValidation(): void
    {
        $this->asAdmin()->post('admin/products', ['category_id' => '999', 'name' => '', 'price' => '-1', 'old_price' => 'abc', 'stock' => '1.5', 'description' => '']);
        $this->assertSame(['category_id', 'name', 'price', 'old_price', 'stock'], array_keys(session('errors')));

        $this->asAdmin()->post('admin/products', ['category_id' => $this->categoryId('Fashion'), 'name' => 'Kaos Oversize Basic', 'price' => '1', 'old_price' => '', 'stock' => '1']);
        $this->assertSame('Nama produk sudah dipakai.', session('errors')['name']);
        $this->seeNumRecords(6, 'products', []);
    }

    public function testListSearchAndFilter(): void
    {
        $r = $this->asAdmin()->get('admin/products', ['q' => 'earbuds']);
        $r->assertSee('TWS Earbuds Pro');
        $r->assertDontSee('Kaos Oversize Basic');

        $r = $this->asAdmin()->get('admin/products', ['category' => $this->categoryId('Fashion')]);
        $r->assertSee('Sneakers Urban Run');
        $r->assertDontSee('Smartwatch Fit 2');
    }

    public function testMissingIdsReturn404(): void
    {
        foreach (['admin/products/999/edit', 'admin/categories/999/edit'] as $url) {
            $r = $this->asAdmin()->get($url);
            $r->assertStatus(404);
            $r->assertSee('Halaman Tidak Ditemukan');
        }
        $this->asAdmin()->post('admin/products/999/delete')->assertStatus(404);
        $this->asAdmin()->post('admin/categories/999', ['name' => 'Apa Saja'])->assertStatus(404);
    }
}
