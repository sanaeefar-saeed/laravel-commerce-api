<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);

        return [
            'sku'         => strtoupper(Str::random(8)),
            'name'        => ucwords($name),
            'slug'        => Str::slug($name).'-'.Str::random(4),
            'description' => $this->faker->paragraph(),
            'price'       => $this->faker->randomFloat(2, 5, 500),
            'qty'         => $this->faker->numberBetween(0, 200),
            'is_active'   => true,
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['qty' => 0]);
    }
}
