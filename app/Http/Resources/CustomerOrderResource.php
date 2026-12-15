<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'order_id' => $this->id,
            'order_number' => $this->order_number,
            'shop_name' => $this->shopkeeper?->shop_name,
            'mobile' => $this->shopkeeper?->mobile,
            'order_name' => $this->order_name ?: 'Order #'.$this->id,
            'total_price' => $this->total_amount,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'status' => $this->status,
            'status_label' => Order::statusLabel((string) $this->status),
            'date_time' => optional($this->placed_at ?? $this->created_at)->toDateTimeString(),
            'items_count' => (int) ($this->order_items_count ?? 0),
        ];
    }
}
