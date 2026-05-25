<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'sku'      => $this->sku,
            'name'     => $this->name,
            'price'    => (float) $this->price,
            'qty'      => $this->qty,
            'subtotal' => $this->subtotal(),
        ];
    }
}
