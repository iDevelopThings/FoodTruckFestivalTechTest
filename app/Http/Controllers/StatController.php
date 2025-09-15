<?php

namespace App\Http\Controllers;

use App\Http\Resources\FoodTruckResource;
use App\Models\FoodTruck;
use App\Models\MenuItem;

class StatController extends Controller
{
    public function __invoke() {
        $totalItems = MenuItem::query()->where('is_available', true)->count();

        $avgPrice = MenuItem::query()
            ->where('is_available', true)
            ->avg('price');

        $mostExpensiveTruck = FoodTruck::query()
            ->withSum('availableItems', 'price')
            ->orderBy('menu_items_sum_price', 'desc')
            ->first();

        $percentOfVeganOptions = MenuItem::query()
            ->where('is_vegetarian', true)
            ->where('is_available', true)
            ->count();

        $percentOfVeganOptions = $percentOfVeganOptions / $totalItems;

        return response()->json([
            'avg_price'            => $avgPrice,
            'most_expensive_truck' => new FoodTruckResource($mostExpensiveTruck),
            'pct_vegan_items'      => $percentOfVeganOptions,
        ]);

    }
}
