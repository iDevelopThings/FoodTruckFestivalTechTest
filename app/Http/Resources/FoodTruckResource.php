<?php

namespace App\Http\Resources;

use App\Models\FoodTruck;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin FoodTruck */
class FoodTruckResource extends JsonResource
{
    public function toArray(Request $request) : array {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'food_type'     => $this->food_type,
            'description'   => $this->description,
            'prep_time'     => $this->prep_time,
            'avg_rating'    => $this->avg_rating,
            'dietary_score' => $this->dietary_score,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,

            'ratings_sum_rating' => $this->whenAggregated('ratings', 'rating', 'sum'),
        ];
    }
}
