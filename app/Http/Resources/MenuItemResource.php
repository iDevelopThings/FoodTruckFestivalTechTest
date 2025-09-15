<?php

namespace App\Http\Resources;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin MenuItem */
class MenuItemResource extends JsonResource
{
    public function toArray(Request $request) : array {
        return [
            'truck' => new FoodTruckResource($this->whenLoaded('foodTruck')),

            'id'            => $this->id,
            'name'          => $this->name,
            'price'         => $this->price,
            'discount'      => $this->discount_amount,
            'category'      => $this->category,
            'is_vegetarian' => $this->is_vegetarian,
            'is_available'  => $this->is_available,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,

            'food_truck_id' => $this->food_truck_id,

        ];
    }
}
