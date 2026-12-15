<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerShopResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $lang = strtolower(
            $request->header('lang')
            ?? $request->header('Accept-Language', 'en')
        );

        return [

            'shopkeeper_id' => $this->id,

            'shop_name' => $lang === 'hi'
                ? ($this->shop_name_hi ?: $this->shop_name)
                : $this->shop_name,

            'owner_name' => $lang === 'hi'
                ? ($this->owner_name_hi ?: $this->owner_name)
                : $this->owner_name,

            'mobile' => $this->mobile,

            'shop_category' => $lang === 'hi'
                ? ($this->shopCategory?->name_hi ?: $this->shopCategory?->name)
                : $this->shopCategory?->name,

            'business_address' => $lang === 'hi'
                ? ($this->business_address_hi ?: $this->business_address)
                : $this->business_address,

            'rating' => $this->rating,

            'total_products' => (int) ($this->shopkeeper_products_count ?? 0),

            'created_at' => optional($this->created_at)->toDateTimeString(),

            'image' => $this->shop_img
                ? asset($this->shop_img)
                : null,

            'distance' => isset($this->distance)
                ? round($this->distance, 2) . ($lang === 'hi' ? ' किमी' : ' KM')
                : null,

            'status' => rand(0, 1)
                ? ($lang === 'hi' ? 'खुला' : 'Open')
                : ($lang === 'hi' ? 'बंद' : 'Closed'),

            'delivery_status' => rand(0, 1)
                ? ($lang === 'hi' ? 'उपलब्ध' : 'able')
                : ($lang === 'hi' ? 'अनुपलब्ध' : 'enable'),

            'delivery_time' => rand(10, 30) .
                ($lang === 'hi' ? ' मिनट' : ' mins'),
        ];
    }
}