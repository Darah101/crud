<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_create_products(): void
    {
        $this->post(route('products.store'), [
            'name' => 'Widget',
            'description' => 'A widget',
            'price' => 10,
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('products', 0);
    }

    public function test_guests_cannot_update_or_delete_products(): void
    {
        $product = Product::create([
            'name' => 'Widget',
            'description' => 'A widget',
            'price' => 10,
        ]);

        $this->put(route('products.update', $product), [
            'name' => 'Hacked',
            'description' => 'Hacked',
            'price' => 1,
        ])->assertRedirect(route('login'));

        $this->delete(route('products.destroy', $product))->assertRedirect(route('login'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Widget']);
    }

    public function test_guests_can_browse_products(): void
    {
        $this->get(route('products.index'))->assertOk();
    }

    public function test_authenticated_users_can_create_products(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('products.store'), [
                'name' => 'Widget',
                'description' => 'A widget',
                'price' => 10,
            ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Widget']);
    }

    public function test_product_input_is_validated(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('products.store'), [
                'name' => str_repeat('a', 256),
                'description' => 'A widget',
                'price' => 'free',
            ])->assertSessionHasErrors(['name', 'price']);

        $this->assertDatabaseCount('products', 0);
    }
}
