<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkout
    ) {
    }

    public function store(CheckoutRequest $request): JsonResponse
    {
        $order = $this->checkout->placeOrder(
            $request->validated('customer_email'),
            $request->validated('items')
        );

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }
}
