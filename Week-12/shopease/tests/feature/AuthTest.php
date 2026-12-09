<?php

namespace Tests\Feature;

use App\Database\Seeds\UserSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Alur autentikasi ShopEase pada database uji (SQLite in-memory).
 *
 * @internal
 */
final class AuthTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = UserSeeder::class;

    private const NEW_USER = ['name' => 'Bramantya Saputra', 'email' => 'Bram@Example.com', 'password' => 'rahasia123', 'password_confirm' => 'rahasia123'];

    protected function setUp(): void
    {
        parent::setUp();
        // CSRF tetap aktif di aplikasi; dimatikan hanya untuk pengujian otomatis
        config('Filters')->globals['before'] = array_values(array_diff(config('Filters')->globals['before'], ['csrf']));
        $_SESSION = [];
    }

    public function testRegisterHashesPasswordAndRedirectsToLogin(): void
    {
        $r = $this->post('register', self::NEW_USER);
        $r->assertRedirectTo(url_to('login'));

        $user = $this->grabFromDatabase('users', 'password_hash', ['email' => 'bram@example.com']);
        $this->assertNotSame('rahasia123', $user);
        $this->assertTrue(password_verify('rahasia123', $user));
        $this->seeInDatabase('users', ['email' => 'bram@example.com', 'role' => 'customer']);
    }

    public function testRegisterValidation(): void
    {
        $this->post('register', ['name' => '', 'email' => 'bukan-email', 'password' => '123', 'password_confirm' => '999']);
        $this->assertSame(['name', 'email', 'password', 'password_confirm'], array_keys(session('errors')));

        $_SESSION = [];
        $this->post('register', ['email' => 'budi@shopease.id', 'role' => 'admin'] + self::NEW_USER);
        $this->assertSame('Email sudah terdaftar. Silakan login.', session('errors')['email']);
        $this->seeNumRecords(2, 'users', []);
    }

    public function testRegisterCannotChooseAdminRole(): void
    {
        $this->post('register', ['role' => 'admin'] + self::NEW_USER);
        $this->seeInDatabase('users', ['email' => 'bram@example.com', 'role' => 'customer']);
    }

    public function testLoginWithWrongCredentialsFails(): void
    {
        foreach ([['budi@shopease.id', 'salah12345'], ['tidakada@shopease.id', 'password123']] as [$email, $pw]) {
            $_SESSION = [];
            $r = $this->post('login', ['email' => $email, 'password' => $pw]);
            $r->assertRedirect();
            $this->assertSame('Email atau kata sandi salah.', session('error'));
            $this->assertNull(session('user'));
        }

        $_SESSION = [];
        $this->post('login', ['email' => '', 'password' => '']);
        $this->assertCount(2, session('errors'));
    }

    public function testProtectedPageRedirectsGuestThenReturnsAfterLogin(): void
    {
        $r = $this->get('account');
        $r->assertRedirectTo(url_to('login'));

        // withSession() tanpa argumen = lanjutkan sesi saat ini (redirect_url dari filter)
        $r = $this->withSession()->post('login', ['email' => 'BUDI@shopease.id', 'password' => 'password123']);
        $r->assertRedirectTo(url_to('account'));
        $this->assertSame('budi@shopease.id', session('user')['email']);

        $r = $this->withSession()->get('account');
        $r->assertStatus(200);
        $r->assertSee('Budi Pelanggan');
        $this->assertStringContainsString('no-store', $r->response()->getHeaderLine('Cache-Control'));
    }

    public function testLoggedInUserIsKeptAwayFromLoginAndRegister(): void
    {
        $user = ['user' => ['id' => 1, 'name' => 'Admin ShopEase', 'email' => 'admin@shopease.id', 'role' => 'admin']];
        $this->withSession($user)->get('login')->assertRedirectTo(url_to('account'));
        $this->withSession($user)->get('register')->assertRedirectTo(url_to('account'));
    }

    public function testLogoutEndsSession(): void
    {
        $this->post('login', ['email' => 'admin@shopease.id', 'password' => 'password123']);
        $this->assertNotNull(session('user'));

        $this->withSession()->get('account')->assertStatus(200);

        $r = $this->withSession()->post('logout');
        $r->assertRedirectTo(url_to('login'));
        $this->assertNull(session('user'));

        $this->withSession()->get('account')->assertRedirectTo(url_to('login'));
    }

    public function testNavbarShowsLoginStateAndLogoutNeedsPost(): void
    {
        $r = $this->get('/');
        $r->assertSee('Masuk');
        $r = $this->withSession(['user' => ['id' => 2, 'name' => 'Budi Pelanggan', 'email' => 'budi@shopease.id', 'role' => 'customer']])->get('/');
        $r->assertSee('Budi Pelanggan');
        $r->assertSee('Logout');
        $this->get('logout')->assertStatus(404); // logout hanya lewat POST (tidak bisa dipicu tautan)
    }
}
