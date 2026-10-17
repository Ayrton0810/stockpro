<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosSaleTest extends TestCase
{
    use RefreshDatabase;

    private User $cashier;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        User::factory()->owner()->create();
        $this->cashier = User::factory()->cashier()->create();
        $this->category = Category::create(['name' => 'General', 'slug' => 'general']);
    }

    private function product(array $attrs = []): Product
    {
        return Product::factory()->create(array_merge([
            'category_id' => $this->category->id,
            'sale_price' => 10,
            'current_stock' => 5,
            'is_active' => true,
        ], $attrs));
    }

    private function sell(array $items, array $extra = [])
    {
        return $this->actingAs($this->cashier)->postJson('/pos', array_merge([
            'items' => $items,
            'payment_method' => 'cash',
            'paid_amount' => 1000,
        ], $extra));
    }

    public function test_a_sale_discounts_stock_and_records_the_movement(): void
    {
        $product = $this->product();

        $response = $this->sell([['product_id' => $product->id, 'quantity' => 2]]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertSame(3, $product->fresh()->current_stock);

        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => 2,
            'previous_stock' => 5,
            'new_stock' => 3,
        ]);
    }

    public function test_invoice_number_is_derived_from_the_sale_id(): void
    {
        $product = $this->product(['current_stock' => 50]);

        $first = $this->sell([['product_id' => $product->id, 'quantity' => 1]])->json('invoice_number');
        $second = $this->sell([['product_id' => $product->id, 'quantity' => 1]])->json('invoice_number');

        $sales = Sale::orderBy('id')->get();

        $this->assertSame('V-' . str_pad($sales[0]->id, 6, '0', STR_PAD_LEFT), $first);
        $this->assertSame('V-' . str_pad($sales[1]->id, 6, '0', STR_PAD_LEFT), $second);
        $this->assertNotSame($first, $second);
        $this->assertStringStartsNotWith('TMP-', $first);
    }

    public function test_repeated_lines_of_the_same_product_cannot_oversell_stock(): void
    {
        $product = $this->product(['current_stock' => 5]);

        // 3 + 3 = 6 unidades pedidas con solo 5 en stock.
        $response = $this->sell([
            ['product_id' => $product->id, 'quantity' => 3],
            ['product_id' => $product->id, 'quantity' => 3],
        ]);

        $response->assertStatus(422)->assertJson(['success' => false]);
        $this->assertSame(5, $product->fresh()->current_stock);
        $this->assertSame(0, Sale::count());
    }

    public function test_repeated_lines_are_summed_into_a_single_sale_item(): void
    {
        $product = $this->product(['current_stock' => 10]);

        $this->sell([
            ['product_id' => $product->id, 'quantity' => 2],
            ['product_id' => $product->id, 'quantity' => 3],
        ])->assertOk();

        $this->assertSame(5, $product->fresh()->current_stock);
        $this->assertDatabaseCount('sale_items', 1);
        $this->assertDatabaseHas('sale_items', ['product_id' => $product->id, 'quantity' => 5]);
    }

    public function test_inactive_products_cannot_be_sold(): void
    {
        $product = $this->product(['is_active' => false]);

        $this->sell([['product_id' => $product->id, 'quantity' => 1]])->assertStatus(422);

        $this->assertSame(5, $product->fresh()->current_stock);
        $this->assertSame(0, Sale::count());
    }

    public function test_insufficient_payment_is_rejected_and_nothing_is_saved(): void
    {
        $product = $this->product(['sale_price' => 100]);

        $this->sell([['product_id' => $product->id, 'quantity' => 1]], ['paid_amount' => 50])->assertStatus(422);

        $this->assertSame(5, $product->fresh()->current_stock);
        $this->assertSame(0, Sale::count());
        $this->assertSame(0, InventoryMovement::count());
    }

    public function test_insufficient_stock_is_rejected(): void
    {
        $product = $this->product(['current_stock' => 1]);

        $this->sell([['product_id' => $product->id, 'quantity' => 2]])->assertStatus(422);

        $this->assertSame(1, $product->fresh()->current_stock);
    }
}
