<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Encapsulates checkout business logic: validates stock, decrements inventory
 * atomically inside a DB transaction, and creates the order with line items.
 */
class CheckoutService
{
    /**
     * @param  array<int, array{sku: string, qty: int}>  $lines
     * @throws InsufficientStockException
     */
    public function placeOrder(string $customerEmail, array $lines): Order
    {
        return DB::transaction(function () use ($customerEmail, $lines) {
            $total = 0.0;
            $resolved = [];

            foreach ($lines as $line) {
                // Lock the row to prevent oversell under concurrency.
                $product = Product::where('sku', $line['sku'])->lockForUpdate()->firstOrFail();

                if (! $product->isAvailable($line['qty'])) {
                    throw new InsufficientStockException(
                        "Not enough stock for {$product->sku} (requested {$line['qty']}, available {$product->qty})."
                    );
                }

                $product->decrement('qty', $line['qty']);
                $total += (float) $product->price * $line['qty'];
                $resolved[] = [$product, $line['qty']];
            }

            $order = Order::create([
                'reference'      => strtoupper('ORD-'.Str::random(10)),
                'customer_email' => $customerEmail,
                'status'         => Order::STATUS_PENDING,
                'total'          => $total,
            ]);

            foreach ($resolved as [$product, $qty]) {
                $order->items()->create([
                    'product_id' => $product->id,
                    'sku'        => $product->sku,
                    'name'       => $product->name,
                    'price'      => $product->price,
                    'qty'        => $qty,
                ]);
            }

            return $order->load('items');
        });
    }
}
