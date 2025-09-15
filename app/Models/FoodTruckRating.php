<?php

namespace App\Models;

use App\Observers\FoodTruckRatingObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy([FoodTruckRatingObserver::class])]
class FoodTruckRating extends Model
{
    protected $fillable = [
        'ip',
        'rating',
        'comment',
        'food_truck_id',
    ];

    /** @return BelongsTo<FoodTruck, FoodTruckRating> */
    public function foodTruck() : BelongsTo {
        return $this->belongsTo(FoodTruck::class);
    }
}
