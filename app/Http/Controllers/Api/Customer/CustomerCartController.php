<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\Customer\CartDecrementRequest;
use App\Http\Requests\Api\Customer\CartIncrementRequest;
use App\Http\Resources\CustomerCartItemResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CustomerCartController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        try {
            $customerId = (int) $request->user()->id;
            $items = $this->cartItemsQuery($customerId)->get();

            return $this->successResponse('Data fetched successfully', [
                'cart_items' => CustomerCartItemResource::collection($items)->resolve(),
                ...$this->cartSummary($customerId),
            ]);
        } catch (Throwable $exception) {
            return $this->exceptionResponse(
                $exception,
                'Unable to fetch cart right now. Please try again.'
            );
        }
    }

    public function increment(CartIncrementRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $customerId = (int) $request->user()->id;
            $productId = (int) $request->input('product_id');

            $product = Product::query()
                ->where('id', $productId)
                ->where('status', Product::STATUS_ACTIVE)
                ->first();

            if (! $product) {
                DB::rollBack();

                return $this->errorResponse('Product is not available', 404);
            }

            if ((int) $product->product_stock <= 0) {
                DB::rollBack();

                return $this->errorResponse('Product stock is not available', 422);
            }

            $cartItem = CartItem::query()
                ->where('customer_id', $customerId)
                ->where('product_id', $productId)
                ->first();

            $newQuantity = $cartItem ? ((int) $cartItem->quantity + 1) : 1;

            if ($newQuantity > (int) $product->product_stock) {
                DB::rollBack();

                return $this->errorResponse('Product stock is not available', 422);
            }

            $this->ensureCartRow($customerId);

            if ($cartItem) {
                $cartItem->quantity = $newQuantity;
                $cartItem->save();
            } else {
                $cartItem = CartItem::create([
                    'customer_id' => $customerId,
                    'product_id' => $productId,
                    'quantity' => 1,
                ]);
            }

            DB::commit();

            $cartItem->load(['product:id,shopkeeper_id,product_name,product_image,product_price', 'product.shopkeeper:id,shop_name']);

            return $this->successResponse('Cart updated successfully', [
                'cart_item' => (new CustomerCartItemResource($cartItem))->resolve(),
                ...$this->cartSummary($customerId),
            ]);
        } catch (Throwable $exception) {
            DB::rollBack();

            return $this->exceptionResponse(
                $exception,
                'Unable to update cart right now. Please try again.'
            );
        }
    }

    public function decrement(CartDecrementRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $customerId = (int) $request->user()->id;
            $productId = (int) $request->input('product_id');

            $cartItem = CartItem::query()
                ->where('customer_id', $customerId)
                ->where('product_id', $productId)
                ->first();

            if (! $cartItem) {
                DB::rollBack();

                return $this->errorResponse('Cart item not found', 404);
            }

            if ((int) $cartItem->quantity > 1) {
                $cartItem->quantity = (int) $cartItem->quantity - 1;
                $cartItem->save();
            } else {
                $cartItem->delete();
                $cartItem = null;
            }

            DB::commit();

            if ($cartItem) {
                $cartItem->load(['product:id,shopkeeper_id,product_name,product_image,product_price', 'product.shopkeeper:id,shop_name']);
            }

            return $this->successResponse('Cart updated successfully', [
                'cart_item' => $cartItem ? (new CustomerCartItemResource($cartItem))->resolve() : null,
                ...$this->cartSummary($customerId),
            ]);
        } catch (Throwable $exception) {
            DB::rollBack();

            return $this->exceptionResponse(
                $exception,
                'Unable to update cart right now. Please try again.'
            );
        }
    }

    public function remove(Request $request, int $id): JsonResponse
    {
        try {
            $customerId = (int) $request->user()->id;
            $cartItem = CartItem::query()
                ->where('customer_id', $customerId)
                ->where('id', $id)
                ->first();

            if (! $cartItem) {
                return $this->errorResponse('Cart item not found or unauthorized', 404);
            }

            $cartItem->delete();

            return $this->successResponse('Cart item removed successfully', [
                ...$this->cartSummary($customerId),
            ]);
        } catch (Throwable $exception) {
            return $this->exceptionResponse(
                $exception,
                'Unable to remove cart item right now. Please try again.'
            );
        }
    }

    private function cartItemsQuery(int $customerId)
    {
        return CartItem::query()
            ->with([
                'product:id,shopkeeper_id,product_name,product_image,product_price',
                'product.shopkeeper:id,shop_name',
            ])
            ->where('customer_id', $customerId)
            ->latest('id');
    }

    private function cartSummary(int $customerId): array
    {
        $items = DB::table('cart_items')
            ->join('products', 'products.id', '=', 'cart_items.product_id')
            ->where('cart_items.customer_id', $customerId)
            ->selectRaw('COALESCE(SUM(cart_items.quantity), 0) as total_items')
            ->selectRaw('COALESCE(SUM(cart_items.quantity * products.product_price), 0) as subtotal')
            ->first();

        return [
            'subtotal' => number_format((float) ($items->subtotal ?? 0), 2, '.', ''),
            'total_items' => (int) ($items->total_items ?? 0),
        ];
    }

    private function ensureCartRow(int $customerId): void
    {
        if (! Schema::hasTable('carts') || ! Schema::hasColumn('carts', 'customer_id')) {
            return;
        }

        Cart::query()->firstOrCreate(['customer_id' => $customerId]);
    }
}

