<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use App\Services\OngkirService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UMKMFlowTest extends TestCase
{
    use RefreshDatabase;

    private function shopFor(string $city = 'Bandung'): array
    {
        $seller = User::factory()->create(['role' => 'penjual']);
        $shop = Shop::factory()->for($seller)->create(['city' => $city, 'postal_code' => '40111']);

        return [$seller, $shop];
    }

    public function test_guest_is_redirected_to_login_for_cart(): void
    {
        $this->get(route('cart.index'))->assertRedirect(route('login'));
    }

    public function test_checkout_creates_pending_order_and_decrements_stock(): void
    {
        [$seller, $shop] = $this->shopFor();
        $product = Product::factory()->for($shop)->create(['price' => 50000, 'stock' => 5]);
        $buyer = User::factory()->create(['role' => 'pembeli']);

        $this->actingAs($buyer)
            ->post(route('cart.store', $product->slug), ['quantity' => 2])
            ->assertRedirect();

        $this->post(route('checkout.store'), [
            'recipient_name' => 'Dani Pramudya',
            'phone' => '081234567890',
            'address' => 'Jl. Contoh 1, Bandung',
            'city' => 'Bandung',
            'postal_code' => '40123',
        ])->assertRedirect(route('orders.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
        $this->assertDatabaseCount('orders', 1);

        $order = Order::firstOrFail();
        $this->assertSame('pending', $order->status);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame(100000 + $order->shipping_cost, $order->total);
        $this->assertSame(1, $order->items()->count());
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_checkout_is_rolled_back_when_stock_is_insufficient(): void
    {
        [$seller, $shop] = $this->shopFor();
        $product = Product::factory()->for($shop)->create(['price' => 40000, 'stock' => 1]);
        $buyer = User::factory()->create(['role' => 'pembeli']);

        $cart = Cart::create(['user_id' => $buyer->id]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($buyer)
            ->post(route('checkout.store'), [
                'recipient_name' => 'Dani',
                'phone' => '081234567890',
                'address' => 'Jl. Contoh 1',
                'city' => 'Bandung',
            ])
            ->assertSessionHasErrors('checkout');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 1]);
    }

    public function test_seller_can_create_product_with_image(): void
    {
        Storage::fake('public');

        [$seller, $shop] = $this->shopFor();

        $this->actingAs($seller)
            ->post(route('seller.products.store'), [
                'name' => 'Kue Uji Coba',
                'category_id' => \App\Models\Category::factory()->create()->id,
                'description' => 'Produk uji upload foto.',
                'price' => 30000,
                'stock' => 10,
                'image' => \Illuminate\Http\Testing\File::fake()->createWithContent('kue.jpg', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')),
            ])
            ->assertRedirect(route('seller.products.index'));

        $product = Product::where('name', 'Kue Uji Coba')->firstOrFail();
        $this->assertSame($shop->id, $product->shop_id);
        $this->assertNotNull($product->image_path);
        $this->assertTrue(Storage::disk('public')->exists($product->image_path));
    }

    public function test_seller_cannot_edit_product_of_another_seller(): void
    {
        [$seller, $shop] = $this->shopFor();
        $product = Product::factory()->for($shop)->create();

        $other = User::factory()->create(['role' => 'penjual']);
        $otherShop = Shop::factory()->for($other)->create();
        $foreignProduct = Product::factory()->for($otherShop)->create();

        $this->actingAs($seller)->get(route('seller.products.edit', $foreignProduct))->assertForbidden();
        $this->assertNotSame($product->id, $foreignProduct->id);
    }

    public function test_buyer_can_pay_order_with_sandbox(): void
    {
        [$seller, $shop] = $this->shopFor();
        $product = Product::factory()->for($shop)->create(['price' => 25000, 'stock' => 10]);
        $buyer = User::factory()->create(['role' => 'pembeli']);

        $this->actingAs($buyer)->post(route('cart.store', $product->slug), ['quantity' => 1])->assertRedirect();

        $this->post(route('checkout.store'), [
            'recipient_name' => 'Dani',
            'phone' => '081234567890',
            'address' => 'Jl. Contoh 1',
            'city' => 'Bandung',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('pending', $order->status);

        $this->post(route('orders.pay', $order))
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('processing', $order->status);
        $this->assertNotNull($order->payment_ref);
        $this->assertNotNull($order->paid_at);
    }

    public function test_admin_dashboard_is_only_for_admins(): void
    {
        $buyer = User::factory()->create(['role' => 'pembeli']);
        $this->actingAs($buyer)->get(route('admin.dashboard'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_catalog_search_filters_products(): void
    {
        [$seller, $shop] = $this->shopFor();
        Product::factory()->for($shop)->create(['name' => 'Kopi Sultung', 'price' => 60000]);
        Product::factory()->for($shop)->create(['name' => 'Lampu Hias', 'price' => 80000]);

        $this->get(route('catalog.index', ['q' => 'Sultung']))
            ->assertOk()
            ->assertSee('Kopi Sultung')
            ->assertDontSee('Lampu Hias');
    }

    public function test_ongkir_service_falls_back_to_simulation(): void
    {
        $result = app(OngkirService::class)->estimate('Bandung', 'Yogyakarta', 2000);

        $this->assertSame('simulasi', $result['source']);
        $this->assertGreaterThan(0, $result['cost']);
        $this->assertNotEmpty($result['etas']);
    }
}
