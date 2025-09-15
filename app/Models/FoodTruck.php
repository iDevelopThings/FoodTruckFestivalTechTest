<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FoodTruck extends Model
{
    protected $fillable = [
        'name',
        'owner_name',
        'food_type',
        'description',
        'email',
        'prep_time',
        'avg_rating',
    ];

    /** @return HasMany<FoodTruckRating, FoodTruck> */
    public function ratings() : HasMany {
        return $this->hasMany(FoodTruckRating::class);
    }

    /** @return HasMany<MenuItem, FoodTruck> */
    public function items() : HasMany {
        return $this->hasMany(MenuItem::class);
    }

    /** @return HasMany<MenuItem, FoodTruck> */
    public function availableItems() : HasMany {
        return $this->hasMany(MenuItem::class)
            ->where('is_available', true);
    }

    /** @return HasOne<MenuItem, FoodTruck> */
    public function dailySpecial() : HasOne {
        return $this->hasOne(MenuItem::class, 'id', 'daily_special_id');
    }
}
