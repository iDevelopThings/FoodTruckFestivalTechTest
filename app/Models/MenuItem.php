<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    protected $fillable = [
        'food_truck_id',
        'name',
        'price',
        'category',
        'is_vegetarian',
        'is_available',
    ];

    protected function casts() : array {
        return [
            'is_vegetarian' => 'boolean',
            'is_available'  => 'boolean',
        ];
    }

    /** @return BelongsTo<FoodTruck, MenuItem> */
    public function foodTruck() : BelongsTo {
        return $this->belongsTo(FoodTruck::class);
    }

}
