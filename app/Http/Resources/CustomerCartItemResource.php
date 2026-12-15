<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerCartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'cart_item_id' => $this->id,
            'product_id' => $this->product_id,
            'product_name' => $this->product?->product_name,
            'product_image_url' => $this->product?->product_image_url,
            'product_price' => $this->product?->product_price,
            'quantity' => (int) $this->quantity,
            'item_total' => number_format(((float) ($this->product?->product_price ?? 0) * (int) $this->quantity), 2, '.', ''),
            'shopkeeper_id' => $this->product?->shopkeeper_id,
            'shop_name' => $this->product?->shopkeeper?->shop_name,
        ];
    }
}
