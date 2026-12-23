<?php

namespace Tests\Feature;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('users');
        Schema::dropIfExists('transaksi_sewa');
        Schema::dropIfExists('petugas');
        Schema::dropIfExists('mobil');
        Schema::dropIfExists('pelanggan');

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->increments('pelanggan_id');
            $table->string('nama_pelanggan', 100);
            $table->string('nik', 20)->unique();
            $table->string('no_hp', 15);
            $table->string('alamat', 150);
        });

        Schema::create('mobil', function (Blueprint $table) {
            $table->increments('mobil_id');
            $table->string('plat_nomor', 15)->unique();
            $table->string('merk', 50);
            $table->string('model', 50);
            $table->integer('tahun');
            $table->integer('harga_sewa');
            $table->string('status', 20)->default('Tersedia');
        });

        Schema::create('petugas', function (Blueprint $table) {
            $table->increments('petugas_id');
            $table->string('nama_petugas', 100);
            $table->string('jabatan', 50);
            $table->string('no_hp', 15);
        });

        Schema::create('transaksi_sewa', function (Blueprint $table) {
            $table->increments('sewa_id');
            $table->unsignedInteger('pelanggan_id');
            $table->unsignedInteger('mobil_id');
            $table->unsignedInteger('petugas_id');
            $table->date('tgl_sewa');
            $table->date('tgl_kembali');
            $table->integer('lama_sewa');
            $table->integer('total_bayar');
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 100)->unique();
            $table->string('password', 255);
            $table->string('role', 20)->default('customer');
            $table->unsignedInteger('pelanggan_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function test_public_catalog_page_renders_successfully(): void
    {
        Mobil::create([
            'plat_nomor' => 'D 1234 ABC',
            'merk' => 'Toyota',
            'model' => 'Avanza',
            'tahun' => 2022,
            'harga_sewa' => 350000,
            'status' => 'Tersedia',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Toyota');
        $response->assertSee('Avanza');
        $response->assertSee('Tersedia');
        $response->assertSee('images/cars/hero-car.jpg');
        $response->assertSee('images/cars/avanza.jpg');
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_customer_registration_creates_pelanggan_and_user(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siti Rahmawati',
            'email' => 'siti@rentcar.test',
            'nik' => '3277010202980002',
            'no_hp' => '081298765432',
            'alamat' => 'Jl. Braga No. 45, Bandung',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('customer.sewa.index'));
        $this->assertAuthenticated();

        $pelanggan = Pelanggan::where('nik', '3277010202980002')->first();
        $this->assertNotNull($pelanggan);

        $user = User::where('email', 'siti@rentcar.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('customer', $user->role);
        $this->assertSame($pelanggan->pelanggan_id, $user->pelanggan_id);
    }

    public function test_customer_is_blocked_from_admin_dashboard(): void
    {
        $pelanggan = Pelanggan::create([
            'nama_pelanggan' => 'Budi Santoso',
            'nik' => '3277010101990001',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Sudirman No. 12',
        ]);

        $customer = User::create([
            'name' => 'Budi Santoso',
            'email' => 'customer@rentcar.test',
            'password' => 'password',
            'role' => 'customer',
            'pelanggan_id' => $pelanggan->pelanggan_id,
        ]);

        $response = $this->actingAs($customer)->get('/dashboard');

        $response->assertRedirect(route('customer.sewa.index'));
        $response->assertSessionHas('error');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Administrator RentCar',
            'email' => 'admin@rentcar.test',
            'password' => 'password',
            'role' => 'admin',
            'pelanggan_id' => null,
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Total Pelanggan');
    }

    public function test_user_can_login_and_logout(): void
    {
        $admin = User::create([
            'name' => 'Administrator RentCar',
            'email' => 'admin@rentcar.test',
            'password' => 'password',
            'role' => 'admin',
            'pelanggan_id' => null,
        ]);

        $loginResponse = $this->post('/login', [
            'email' => 'admin@rentcar.test',
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);

        $logoutResponse = $this->post('/logout');

        $logoutResponse->assertRedirect(route('katalog'));
        $this->assertGuest();
    }
}
