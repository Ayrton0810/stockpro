<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCostTest extends TestCase
{
    use RefreshDatabase;

    public function test_cost_and_sale_price_are_stored_separately(): void
    {
        $owner = User::factory()->owner()->create();
        $category = Category::create(['name' => 'General', 'slug' => 'general']);

        $this->actingAs($owner)->post('/products', [
            'name' => 'Producto de prueba',
            'sku' => 'SKU-TEST-1',
            'category_id' => $category->id,
            'cost_price' => 4.50,
            'price' => 9.99,
            'stock' => 10,
        ])->assertSessionHasNoErrors();

        $product = Product::where('sku', 'SKU-TEST-1')->firstOrFail();

        $this->assertEquals(4.50, $product->cost_price);
        $this->assertEquals(9.99, $product->sale_price);
    }

    public function test_cost_is_required(): void
    {
        $owner = User::factory()->owner()->create();
        $category = Category::create(['name' => 'General', 'slug' => 'general']);

        $this->actingAs($owner)->post('/products', [
            'name' => 'Sin costo',
            'sku' => 'SKU-TEST-2',
            'category_id' => $category->id,
            'price' => 9.99,
            'stock' => 10,
        ])->assertSessionHasErrors('cost_price');
    }
}
