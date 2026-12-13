<?php

namespace Tests\Feature\Api;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdukApiTest extends TestCase
{
    use RefreshDatabase;

    private Kategori $kategori;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kategori = Kategori::create([
            'nama'      => 'Minuman',
            'deskripsi' => 'Aneka minuman',
        ]);

        $this->user = User::factory()->create([
            'email'    => 'arsyad@teknokrat.ac.id',
            'password' => bcrypt('password'),
        ]);
    }

    public function test_login_returns_sanctum_token_and_rejects_invalid_credentials(): void
    {
        $invalid = $this->postJson('/api/login', [
            'email'    => 'arsyad@teknokrat.ac.id',
            'password' => 'salah',
        ]);

        $invalid->assertStatus(401)
            ->assertJson(['status' => 'gagal']);

        $valid = $this->postJson('/api/login', [
            'email'    => 'arsyad@teknokrat.ac.id',
            'password' => 'password',
        ]);

        $valid->assertStatus(200)
            ->assertJsonStructure(['status', 'message', 'token', 'user' => ['id', 'name', 'email']]);
    }

    public function test_public_endpoints_index_and_show_and_404(): void
    {
        $barang = Barang::create([
            'nama'        => 'Kopi Arabika',
            'sku'         => 'KM-001',
            'harga'       => 75000,
            'stok'        => 12,
            'kategori_id' => $this->kategori->id,
        ]);

        $index = $this->getJson('/api/produk');
        $index->assertStatus(200)
            ->assertJsonPath('status', 'sukses')
            ->assertJsonPath('data.0.nama', 'Kopi Arabika')
            ->assertJsonPath('data.0.kategori', 'Minuman');

        $show = $this->getJson('/api/produk/' . $barang->id);
        $show->assertStatus(200)
            ->assertJsonPath('data.sku', 'KM-001');

        $notFound = $this->getJson('/api/produk/99999');
        $notFound->assertStatus(404)
            ->assertJsonPath('status', 'gagal');
    }

    public function test_protected_endpoints_require_bearer_token(): void
    {
        $this->postJson('/api/produk', [
            'kategori_id' => $this->kategori->id,
            'nama'        => 'Tanpa Token',
            'sku'         => 'KM-401',
            'harga'       => 10000,
            'stok'        => 5,
        ])->assertStatus(401);

        $this->putJson('/api/produk/1', [])->assertStatus(401);
        $this->deleteJson('/api/produk/1')->assertStatus(401);
    }

    public function test_authenticated_crud_validation_unique_ignore_and_logout(): void
    {
        $existing = Barang::create([
            'nama'        => 'Teh Melati',
            'sku'         => 'KM-002',
            'harga'       => 25000,
            'stok'        => 10,
            'kategori_id' => $this->kategori->id,
        ]);

        $login = $this->postJson('/api/login', [
            'email'    => 'arsyad@teknokrat.ac.id',
            'password' => 'password',
        ]);
        $token = $login->json('token');
        auth('web')->logout();
        $this->app['auth']->forgetGuards();
        $headers = ['Authorization' => 'Bearer ' . $token];

        // 422 empty fields
        $this->withHeaders($headers)
            ->postJson('/api/produk', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['kategori_id', 'nama', 'sku', 'harga', 'stok']);

        // 201 create valid
        $created = $this->withHeaders($headers)
            ->postJson('/api/produk', [
                'kategori_id' => $this->kategori->id,
                'nama'        => 'Matcha Latte',
                'sku'         => 'KM-NEW-01',
                'harga'       => 28000,
                'stok'        => 15,
            ]);
        $created->assertStatus(201)
            ->assertJsonPath('data.nama', 'Matcha Latte')
            ->assertJsonPath('data.kategori', 'Minuman');

        $newId = $created->json('data.id');

        // 200 update keeping own SKU (unique ignore)
        $this->withHeaders($headers)
            ->putJson('/api/produk/' . $newId, [
                'kategori_id' => $this->kategori->id,
                'nama'        => 'Matcha Latte Updated',
                'sku'         => 'KM-NEW-01',
                'harga'       => 32000,
                'stok'        => 20,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.nama', 'Matcha Latte Updated');

        // 422 update using another product's SKU
        $this->withHeaders($headers)
            ->putJson('/api/produk/' . $newId, [
                'kategori_id' => $this->kategori->id,
                'nama'        => 'Matcha Latte Updated',
                'sku'         => $existing->sku,
                'harga'       => 32000,
                'stok'        => 20,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['sku']);

        // 200 delete
        $this->withHeaders($headers)
            ->deleteJson('/api/produk/' . $newId)
            ->assertStatus(200)
            ->assertJsonPath('status', 'sukses');

        $this->assertDatabaseMissing('barangs', ['id' => $newId]);

        // 200 logout
        $this->withHeaders($headers)
            ->postJson('/api/logout')
            ->assertStatus(200)
            ->assertJsonPath('status', 'sukses');
    }
}
