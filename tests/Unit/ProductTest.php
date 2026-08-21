<?php

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductTest extends TestCase
{
    public function test_only_name_description_and_price_are_fillable(): void
    {
        $this->assertSame(['name', 'description', 'price'], (new Product)->getFillable());
    }

    public function test_mass_assignment_ignores_guarded_attributes(): void
    {
        $product = new Product([
            'name' => 'Keyboard',
            'description' => 'Mechanical keyboard',
            'price' => 149.99,
            'id' => 42,
        ]);

        $this->assertSame('Keyboard', $product->name);
        $this->assertSame('Mechanical keyboard', $product->description);
        $this->assertSame(149.99, $product->price);
        $this->assertNull($product->id);
    }

    public function test_uses_the_products_table(): void
    {
        $this->assertSame('products', (new Product)->getTable());
    }
}
