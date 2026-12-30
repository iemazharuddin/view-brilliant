<?php

namespace Tests\Feature\Auth;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_authenticated_users_can_view_the_dashboard(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertViewIs('admin.dashboard');

        $response->assertSee('Recent orders')
            ->assertSee(route('admin.orders.index', absolute: false), false)
            ->assertSee(route('admin.categories.index', absolute: false), false)
            ->assertSee(route('admin.products.index', absolute: false), false);
    }

    public function test_dashboard_cards_show_saved_store_data(): void
    {
        $category = Category::create([
            'name' => 'Laptops',
            'slug' => 'laptops',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Work laptop',
            'slug' => 'work-laptop',
            'price' => 999.99,
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = Order::create([
            'customer_name' => 'Test customer',
            'phone' => '555-0100',
            'address' => 'Test address',
            'total_amount' => 999.99,
            'status' => 'pending',
        ]);

        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Total saved products')
            ->assertSee('Laptops')
            ->assertSee('1 items')
            ->assertSee('Pending orders')
            ->assertSee('Create category')
            ->assertSee('Show Laptops')
            ->assertSee('Edit Laptops')
            ->assertSee('Delete Laptops')
            ->assertSee('#' . $order->id);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
