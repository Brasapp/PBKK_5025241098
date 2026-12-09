<?php

namespace Tests\Feature;

use App\Database\Seeds\DemoSeeder;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Uji alur utama kedua latihan memakai database "tests" (SQLite in-memory).
 * Jalankan: vendor/bin/phpunit
 *
 * @internal
 */
final class LatihanTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = DemoSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        // Token CSRF tetap aktif di aplikasi; di pengujian otomatis filter ini dimatikan
        config('Filters')->globals['before'] = array_values(array_diff(config('Filters')->globals['before'], ['csrf']));
    }

    public function testHomeLinksBothExercises(): void
    {
        $r = $this->get('/');
        $r->assertOK();
        $r->assertSee('SIAKAD');
        $r->assertSee('Toko Online');
    }

    public function testSiakadListAndSearch(): void
    {
        $r = $this->get('siakad');
        $r->assertOK();
        $r->assertSee('Andi Pratama');
        $r->assertSee('Siti Rahmawati');
        $r = $this->get('siakad', ['q' => 'siti']);
        $r->assertOK();
        $r->assertSee('Siti Rahmawati');
        $r->assertDontSee('Andi Pratama');
    }

    public function testSiakadCreateUpdateDelete(): void
    {
        $data = ['nim' => '5025241098', 'nama' => 'Bramantya Saputra', 'email' => 'bram@student.its.ac.id', 'prodi' => 'Teknik Informatika', 'angkatan' => '2024', 'ipk' => '3.75'];
        $r = $this->post('siakad/store', $data);
        $r->assertRedirectTo('/siakad');
        $this->seeInDatabase('mahasiswa', ['nim' => '5025241098']);

        $id = $this->grabFromDatabase('mahasiswa', 'id', ['nim' => '5025241098']);
        // update dengan NIM sendiri tidak boleh dianggap duplikat
        $r = $this->post("siakad/{$id}/update", ['ipk' => '3.90'] + $data);
        $r->assertRedirectTo('/siakad');
        $this->seeInDatabase('mahasiswa', ['id' => $id, 'ipk' => '3.90']);

        $r = $this->post("siakad/{$id}/delete");
        $r->assertRedirectTo('/siakad');
        $this->dontSeeInDatabase('mahasiswa', ['id' => $id]);
    }

    public function testSiakadRejectsInvalidAndDuplicate(): void
    {
        $r = $this->post('siakad/store', ['nim' => '12ab', 'nama' => '', 'email' => 'x', 'prodi' => 'Kedokteran', 'angkatan' => '1990', 'ipk' => '5']);
        $r->assertRedirect();
        $r->assertSessionHas('errors');
        $this->assertCount(6, session('errors'));

        $r = $this->post('siakad/store', ['nim' => '5025241001', 'nama' => 'Duplikat', 'email' => 'd@x.id', 'prodi' => 'Sistem Informasi', 'angkatan' => '2024', 'ipk' => '3']);
        $r->assertSessionHas('errors');
        $this->assertSame('NIM sudah terdaftar.', session('errors')['nim']);
        $this->seeNumRecords(3, 'mahasiswa', []);
    }

    public function testMissingIdReturns404(): void
    {
        $this->expectException(PageNotFoundException::class);
        $this->get('siakad/999/edit');
    }

    public function testTokoCatalogFilterAndDetail(): void
    {
        $r = $this->get('toko');
        $r->assertOK();
        $r->assertSee('Headphone Bluetooth');
        $r->assertSee('Stok habis');
        $r = $this->get('toko', ['kategori' => 'Fashion']);
        $r->assertSee('Kaos Polos Premium');
        $r->assertDontSee('Headphone Bluetooth');
        $r = $this->get('toko', ['q' => 'tidakada']);
        $r->assertSee('Produk tidak ditemukan');
        $id = $this->grabFromDatabase('produk', 'id', ['nama' => 'Headphone Bluetooth']);
        $r = $this->get("toko/produk/{$id}");
        $r->assertOK();
        $r->assertSee('Rp 299.000');
    }

    public function testProdukCrudWithValidation(): void
    {
        $r = $this->post('toko/kelola/store', ['nama' => 'Mouse', 'kategori' => 'Elektronik', 'harga' => '-5', 'stok' => 'x']);
        $r->assertSessionHas('errors');
        $this->dontSeeInDatabase('produk', ['nama' => 'Mouse']);

        $r = $this->post('toko/kelola/store', ['nama' => 'Mouse Wireless', 'kategori' => 'Elektronik', 'harga' => '120000', 'stok' => '10', 'deskripsi' => '']);
        $r->assertRedirectTo('/toko/kelola');
        $id = $this->grabFromDatabase('produk', 'id', ['nama' => 'Mouse Wireless']);

        $r = $this->post("toko/kelola/{$id}/update", ['nama' => 'Mouse Wireless', 'kategori' => 'Elektronik', 'harga' => '99000', 'stok' => '8']);
        $r->assertRedirectTo('/toko/kelola');
        $this->seeInDatabase('produk', ['id' => $id, 'harga' => 99000]);

        $r = $this->post("toko/kelola/{$id}/delete");
        $r->assertRedirectTo('/toko/kelola');
        $this->dontSeeInDatabase('produk', ['id' => $id]);
    }
}
