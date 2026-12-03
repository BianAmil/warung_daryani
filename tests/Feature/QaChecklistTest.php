<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QaChecklistTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_access_panel_and_resources(): void
    {
        $admin = User::where('email', 'admin@daryanistore.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get('/admin/products')
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get('/admin/website-settings')
            ->assertStatus(200);
    }

    public function test_non_admin_user_is_forbidden_from_panel(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
        ]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertStatus(403);
    }

    public function test_public_pages_return_http_200(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/tentang')->assertStatus(200);
        $this->get('/produk')->assertStatus(200);
        $this->get('/produk/media-tanam-serbaguna')->assertStatus(200);
        $this->get('/kontak')->assertStatus(200);
    }

    public function test_inactive_product_cannot_be_accessed_publicly(): void
    {
        $product = Product::where('slug', 'media-tanam-serbaguna')->firstOrFail();
        $product->update(['is_active' => false]);

        $this->get('/produk/media-tanam-serbaguna')->assertStatus(404);
    }

    public function test_product_crud_and_site_setting_update(): void
    {
        $created = Product::create([
            'slug' => 'produk-qa-test',
            'name' => 'Produk QA Test',
            'category' => 'HERBAL ALAMI',
            'category_label' => 'Herbal Alami',
            'short_desc' => 'Deskripsi singkat QA.',
            'is_active' => true,
            'sort_order' => 99,
        ]);

        $this->assertDatabaseHas('products', ['slug' => 'produk-qa-test']);

        $created->update(['name' => 'Produk QA Updated']);
        $this->assertDatabaseHas('products', ['name' => 'Produk QA Updated']);

        $created->delete();
        $this->assertDatabaseMissing('products', ['slug' => 'produk-qa-test']);

        SiteSetting::setValue('brand_name', 'Daryani QA Store');
        $this->assertEquals('Daryani QA Store', SiteSetting::getValue('brand_name'));
    }
}
