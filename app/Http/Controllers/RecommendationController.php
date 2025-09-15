<?php

namespace App\Http\Controllers;

use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;

class RecommendationController extends Controller
{
    public function __invoke(MenuItem $item) {
        $items = MenuItem::query()
            ->whereNot('food_truck_id', $item->id)
            ->whereNot('id', $item->id)
            ->where('category', $item->category)
            ->inRandomOrder()
            ->limit(2)
            ->get();

        return MenuItemResource::collection($items);
    }
}
