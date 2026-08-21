<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_reports_validation_errors_and_keeps_input(): void
    {
        $response = $this->from(route('products.create'))->post(route('products.store'), [
            'name' => '',
            'description' => '',
            'price' => 'not-a-number',
        ]);

        $response->assertRedirect(route('products.create'));
        $response->assertSessionHasErrors(['name', 'description', 'price']);
        $this->assertSame(0, Product::count());
    }

    public function test_store_creates_product_and_flashes_success(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => 'Widget',
            'description' => 'A widget',
            'price' => 9.99,
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('products', ['name' => 'Widget']);
    }

    public function test_store_ignores_non_fillable_input(): void
    {
        $this->post(route('products.store'), [
            'name' => 'Widget',
            'description' => 'A widget',
            'price' => 1,
            'id' => 999,
        ]);

        $this->assertDatabaseMissing('products', ['id' => 999]);
    }

    public function test_update_reports_validation_errors(): void
    {
        $product = Product::create(['name' => 'Widget', 'description' => 'A widget', 'price' => 1]);

        $response = $this->from(route('products.edit', $product))
            ->put(route('products.update', $product), ['name' => '', 'description' => '', 'price' => '']);

        $response->assertRedirect(route('products.edit', $product));
        $response->assertSessionHasErrors(['name', 'description', 'price']);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Widget']);
    }

    public function test_show_renders_product(): void
    {
        $product = Product::create(['name' => 'Widget', 'description' => 'A widget', 'price' => 1]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Widget');
    }

    public function test_show_returns_404_for_missing_product(): void
    {
        $this->get(route('products.show', 404))->assertNotFound();
    }

    public function test_destroy_deletes_product_and_flashes_success(): void
    {
        $product = Product::create(['name' => 'Widget', 'description' => 'A widget', 'price' => 1]);

        $response = $this->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_index_shows_flashed_error(): void
    {
        $this->withSession(['error' => 'Product could not be deleted. Please try again.'])
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Product could not be deleted. Please try again.');
    }
}
