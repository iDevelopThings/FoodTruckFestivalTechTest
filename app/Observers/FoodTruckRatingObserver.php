<?php

namespace App\Observers;

use App\Models\FoodTruck;
use App\Models\FoodTruckRating;

class FoodTruckRatingObserver
{
    /**
     * Typically depending on the amount of traffic we'd be expecting, if
     * it's high, we'd also offload that potentially to a queued
     * job, especially if we have millions of db entries,
     * queue would also help with race conditions.
     *
     * @param FoodTruckRating $rating
     */
    public function created(FoodTruckRating $rating) : void {
        $avg = FoodTruckRating::query()
            ->where('food_truck_id', $rating->food_truck_id)
            ->avg('rating');

        FoodTruck::where('id', $rating->food_truck_id)->update(['avg_rating' => $avg]);
    }
}
