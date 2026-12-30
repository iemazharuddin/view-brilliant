<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_product_can_be_ordered_and_accepted_from_the_admin_table(): void
    {
        $category = Category::create([
            'name' => 'Office Gear',
            'slug' => 'office-gear',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Saved laptop',
            'slug' => 'saved-laptop',
            'price' => 125000,
            'stock' => 4,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('Office Gear')
            ->assertSee('/cart/add');

        $this->post(route('cart.add', $product->id), ['quantity' => 1])
            ->assertRedirect(route('cart.index'));

        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('orders.create'))
            ->assertOk()
            ->assertSee($product->name);

        $this->post(route('orders.store'), [
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '03001234567',
            'address' => 'Lahore',
        ])->assertRedirect();

        $order = Order::query()->latest('id')->firstOrFail();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $user->id,
            'status' => 'pending',
            'total_amount' => 125000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee('Accept');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('#' . $order->id)
            ->assertSee(route('admin.orders.show', $order, absolute: false), false);

        $this->patch(route('admin.orders.update', $order), ['status' => 'confirmed'])
            ->assertRedirect(route('admin.orders.index'));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
        ]);
    }
}
