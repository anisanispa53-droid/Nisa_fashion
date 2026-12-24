<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class AppFlowTest extends TestCase
{
    public function test_home_page_loads_with_required_elements(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Nisa');
        $response->assertSee('Fashion create');
        $response->assertSee('Trending Fashion');
        $response->assertSee('Our Products');
        $response->assertSee('What Our Customer Says');
        $response->assertSee('Latest News & Blog', false);
    }

    public function test_catalog_and_product_detail(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);

        $catalogResponse = $this->get('/katalog');
        $catalogResponse->assertStatus(200);
        $catalogResponse->assertSee($product->name);

        $detailResponse = $this->get('/produk/' . $product->slug);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($product->name);
        $detailResponse->assertSee('Pesan Sekarang via WhatsApp');
    }

    public function test_whatsapp_click_lead_recording_and_redirect(): void
    {
        $product = Product::first();
        $initialClicks = $product->wa_clicks_count;

        $response = $this->post('/produk/' . $product->id . '/wa-click', [
            'customer_name' => 'Testing User',
            'size' => 'M',
            'quantity' => 1,
            'notes' => 'Test inquiry'
        ]);

        $response->assertRedirect();
        $this->assertStringContainsString('https://wa.me/', $response->headers->get('Location'));

        $product->refresh();
        $this->assertEquals($initialClicks + 1, $product->wa_clicks_count);

        $this->assertDatabaseHas('wa_clicks', [
            'product_id' => $product->id,
            'customer_name' => 'Testing User',
            'selected_size' => 'M',
        ]);
    }

    public function test_wishlist_session_toggle(): void
    {
        $product = Product::first();

        // Add to wishlist
        $response = $this->post('/wishlist/toggle/' . $product->id);
        $response->assertSessionHas('wishlist', [(int) $product->id]);

        // View Wishlist
        $wishlistPage = $this->get('/wishlist');
        $wishlistPage->assertStatus(200);
        $wishlistPage->assertSee($product->name);

        // Remove from wishlist
        $removeResponse = $this->post('/wishlist/toggle/' . $product->id);
        $removeResponse->assertSessionHas('wishlist', []);
    }

    public function test_admin_dashboard_access_control(): void
    {
        // Guest cannot access admin
        $guestResponse = $this->get('/admin/dashboard');
        $guestResponse->assertRedirect('/login');

        // Customer cannot access admin
        $customer = User::where('role', 'customer')->first();
        $customerResponse = $this->actingAs($customer)->get('/admin/dashboard');
        $customerResponse->assertRedirect('/');

        // Admin can access admin dashboard
        $admin = User::where('role', 'admin')->first();
        $adminResponse = $this->actingAs($admin)->get('/admin/dashboard');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Dashboard Pemasaran Digital');
        $adminResponse->assertSee('Total Produk');
        $adminResponse->assertSee('Total Leads WA');
    }
}
