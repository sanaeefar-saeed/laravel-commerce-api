<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_places_an_order_and_decrements_stock(): void
    {
        $product = Product::factory()->create(['qty' => 10, 'price' => 25.00]);

        $response = $this->postJson('/api/v1/checkout', [
            'customer_email' => 'buyer@example.com',
            'items' => [['sku' => $product->sku, 'qty' => 2]],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.total', 50.0)
            ->assertJsonPath('data.status', 'pending');

        $this->assertSame(8, $product->fresh()->qty);
    }

    public function test_it_rejects_orders_exceeding_stock(): void
    {
        $product = Product::factory()->create(['qty' => 1]);

        $this->postJson('/api/v1/checkout', [
            'customer_email' => 'buyer@example.com',
            'items' => [['sku' => $product->sku, 'qty' => 5]],
        ])->assertStatus(422)
          ->assertJsonPath('error', 'insufficient_stock');

        $this->assertSame(1, $product->fresh()->qty);
    }
}
