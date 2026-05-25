<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_active_products(): void
    {
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/products');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'sku', 'name', 'price', 'in_stock']],
                'links',
                'meta',
            ]);
    }

    public function test_it_filters_by_search_term(): void
    {
        Product::factory()->create(['name' => 'Blue Running Shoes']);
        Product::factory()->create(['name' => 'Red Coffee Mug']);

        $response = $this->getJson('/api/v1/products?search=Shoes');

        $response->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_it_returns_a_single_product(): void
    {
        $product = Product::factory()->create();

        $this->getJson("/api/v1/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.sku', $product->sku);
    }
}
