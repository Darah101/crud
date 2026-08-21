<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_all_products(): void
    {
        $products = Product::factory()->count(3)->create();

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertViewIs('products.products');
        $response->assertViewHas('products', fn ($viewProducts) => $viewProducts->count() === 3);
        $response->assertSeeText($products->first()->name);
    }

    public function test_create_shows_the_creation_form(): void
    {
        $response = $this->get(route('products.create'));

        $response->assertOk();
        $response->assertViewIs('products.create');
        $response->assertViewHas('products');
    }

    public function test_store_persists_a_product_and_redirects_to_the_index(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => 'Desk lamp',
            'description' => 'Adjustable LED desk lamp',
            'price' => '39.50',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('sucess', 'Product created sucessfully.');
        $this->assertDatabaseHas('products', [
            'name' => 'Desk lamp',
            'description' => 'Adjustable LED desk lamp',
            'price' => '39.50',
        ]);
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidProductPayloads(): array
    {
        return [
            'missing name' => [['description' => 'A description', 'price' => '10'], 'name'],
            'missing description' => [['name' => 'A name', 'price' => '10'], 'description'],
            'missing price' => [['name' => 'A name', 'description' => 'A description'], 'price'],
            'non numeric price' => [['name' => 'A name', 'description' => 'A description', 'price' => 'free'], 'price'],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('invalidProductPayloads')]
    public function test_store_rejects_invalid_payloads(array $payload, string $invalidField): void
    {
        $response = $this->post(route('products.store'), $payload);

        $response->assertSessionHasErrors($invalidField);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_show_displays_a_single_product(): void
    {
        // The products.show view does not exist in the application, so a
        // minimal stub is registered to exercise the controller action.
        View::addLocation(__DIR__.'/../fixtures/views');
        $product = Product::factory()->create();

        $response = $this->get(route('products.show', $product));

        $response->assertOk();
        $response->assertViewIs('products.show');
        $response->assertViewHas('product', fn (Product $viewProduct) => $viewProduct->is($product));
    }

    public function test_edit_shows_the_edit_form_for_a_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->get(route('products.edit', $product));

        $response->assertOk();
        $response->assertViewIs('products.edit');
        $response->assertViewHas('product', fn (Product $viewProduct) => $viewProduct->is($product));
        $response->assertSee($product->name);
    }

    public function test_update_changes_the_product_and_redirects_to_the_index(): void
    {
        $product = Product::factory()->create(['name' => 'Old name', 'price' => '5.00']);

        $response = $this->put(route('products.update', $product), [
            'name' => 'New name',
            'description' => 'Updated description',
            'price' => '12.25',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success', 'Product updated successfully.');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'New name',
            'description' => 'Updated description',
            'price' => '12.25',
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('invalidProductPayloads')]
    public function test_update_rejects_invalid_payloads(array $payload, string $invalidField): void
    {
        $product = Product::factory()->create(['name' => 'Untouched']);

        $response = $this->put(route('products.update', $product), $payload);

        $response->assertSessionHasErrors($invalidField);
        $this->assertSame('Untouched', $product->fresh()->name);
    }

    public function test_destroy_deletes_the_product_and_redirects_to_the_index(): void
    {
        $product = Product::factory()->create();

        $response = $this->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success', 'Product deleted successfully.');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_requests_for_a_missing_product_return_not_found(): void
    {
        $this->get('/products/999')->assertNotFound();
        $this->get('/products/999/edit')->assertNotFound();
        $this->delete('/products/999')->assertNotFound();
    }
}
