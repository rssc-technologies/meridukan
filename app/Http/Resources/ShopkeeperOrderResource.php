<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShopkeeperOrderResource extends JsonResource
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
            'order_number' => $this->order_number ?? '',
            'delivery_address' => $this->delivery_address ?? '',
            'pdf' => $this->pdf  ? asset($this->pdf) : '',
            'customer_name' => $this->customer?->name?? '',
            'customer_mobile' => $this->customer?->mobile ?? '',
            'date_time' => optional($this->placed_at ?? $this->created_at)->toDateTimeString(),
            'total_price' => $this->total_amount,
            'status' => $this->status,
            'estimated_price' => $this->estimated_price,
            // 'status_label' => Order::statusLabel((string) $this->status),
            'payment_status' => $this->payment_status ?: 'pending',
            // 'items_count' => (int) ($this->order_items_count ?? $this->orderItems?->count() ?? 0),
        ];
    }
}
