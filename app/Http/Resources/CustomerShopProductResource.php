<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerShopProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'product_id' => $this->id,
            'product_image_url' => $this->product_image_url,
            'product_category' => $this->category?->name,
            'product_name' => $this->product_name,
            'product_price' => $this->product_price,
            'product_stock' => (int) $this->product_stock,
            'cart_quantity' => (int) ($this->cart_quantity ?? 0),
            'is_in_cart' => (int) ($this->cart_quantity ?? 0) > 0,
        ];
    }
}
