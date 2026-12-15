<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        
        $stockQuantity = (int) $this->product_stock;
        $lowStockThreshold = (int) $this->low_stock_threshold;

        if ($stockQuantity <= 0) {
            $stockStatus = 'Out of Stock';
        } elseif ($stockQuantity <= $lowStockThreshold) {
            $stockStatus = 'Low Stock';
        } else {
            $stockStatus = 'In Stock';
        }
        
        return [
            'id' => $this->id,
            'product_image_url' => $this->product_image_url,
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
            ]),
            'product_name' => $this->product_name,
            'product_price' => $this->product_price,
            'product_stock' => $this->product_stock,
            'low_stock_threshold' => $lowStockThreshold,
            'stock_status' => $stockStatus,
            'status' => $this->status,
            'created_date' => $this->created_at instanceof Carbon
                ? $this->created_at->toDateTimeString()
                : $this->created_at,
        ];
    }
}
