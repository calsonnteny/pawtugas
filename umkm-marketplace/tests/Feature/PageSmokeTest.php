<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_pages_render_for_each_role(): void
    {
        $seller = User::factory()->create(['role' => 'penjual']);
        $shop = Shop::factory()->for($seller)->create(['city' => 'Bandung']);
        $product = Product::factory()->for($shop)->create(['price' => 50000, 'stock' => 5]);
        $buyer = User::factory()->create(['role' => 'pembeli']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($buyer)
            ->get(route('catalog.index'))
            ->assertOk()
            ->assertSee($product->name);

        $this->actingAs($buyer)
            ->get(route('products.show', $product->slug))
            ->assertOk();

        $this->actingAs($buyer)
            ->post(route('cart.store', $product->slug), ['quantity' => 1])
            ->assertRedirect();

        $this->actingAs($buyer)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Keranjang');

        $this->actingAs($buyer)
            ->get(route('checkout.index'))
            ->assertOk();

        $this->actingAs($buyer)
            ->post(route('checkout.store'), [
                'recipient_name' => 'Dani',
                'phone' => '081234567890',
                'address' => 'Jl. Contoh 1',
                'city' => 'Bandung',
            ])
            ->assertRedirect(route('orders.index'));

        $order = Order::firstOrFail();

        $this->actingAs($buyer)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee($order->code);

        $this->actingAs($buyer)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->code);

        $this->actingAs($buyer)
            ->get(route('dashboard'))
            ->assertOk();

        $this->actingAs($seller)
            ->get(route('seller.dashboard'))
            ->assertOk();

        $this->actingAs($seller)
            ->get(route('seller.products.index'))
            ->assertOk();

        $this->actingAs($seller)
            ->get(route('seller.products.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk();

        $this->get(route('tracking.show', ['resi' => 'NONRESI']))
            ->assertNotFound();
    }
}
