<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use App\Services\CartService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected CartService $cartService
    ) {}

    public function show(Request $request)
    {
        $cart = $this->cartService->getCart($request->user()->id);

        return $this->successResponse(new CartResource($cart), 'Cart');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['sometimes', 'integer', 'min:1'],
        ]);

        try {
            $cart = $this->cartService->addProduct(
                $request->user()->id,
                $request->integer('product_id'),
                $request->integer('quantity', 1)
            );
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new CartResource($cart), 'Product added to cart', 201);
    }

    public function update(Request $request, int $itemId)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $cart = $this->cartService->updateQuantity($request->user()->id, $itemId, $request->integer('quantity'));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new CartResource($cart), 'Cart updated');
    }

    public function destroy(Request $request, int $itemId)
    {
        $cart = $this->cartService->removeItem($request->user()->id, $itemId);

        if (! $cart) {
            return $this->errorResponse('Cart item not found', 404);
        }

        return $this->successResponse(new CartResource($cart), 'Item removed from cart');
    }

    public function clear(Request $request)
    {
        $cart = $this->cartService->clear($request->user()->id);

        return $this->successResponse(new CartResource($cart), 'Cart cleared');
    }
}