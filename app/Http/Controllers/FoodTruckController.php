<?php

namespace App\Http\Controllers;

use App\Http\Resources\FoodTruckResource;
use App\Http\Resources\MenuItemResource;
use App\Models\FoodTruck;
use App\Models\MenuItem;
use DB;
use Illuminate\Http\Request;

class FoodTruckController extends Controller
{
    public function index(Request $request) {

        $filters = [
            'food_type'     => $request->get('food_type'),
            'is_vegetarian' => $request->boolean('vegetarian', null),
        ];

        $order = $request->get('order', 'id');
        $order = in_array($order, ['id', 'dietary_score', 'avg_rating']) ? $order : null;

        $trucks = FoodTruck::query()
            ->when($filters['food_type'], function ($query) use ($filters) {
                return $query->where('food_type', $filters['food_type']);
            })
            ->when($filters['is_vegetarian'], function ($query) use ($filters) {
                return $query->whereHas('availableItems', function ($query) use ($filters) {
                    return $query->where('is_vegetarian', true);
                });
            })
            ->when($order !== null, function ($query) use ($order) {
                return $query->orderBy($order, 'desc');
            })
            ->paginate();

        return FoodTruckResource::collection($trucks);
    }

    public function popular() {
        //NOTE: It would be more efficient to use the cached avg_rating here...
        //      But... is that what we'd want, since it could change our results?

        $trucks = FoodTruck::query()
            ->withSum('ratings', 'rating')
            ->orderBy('ratings_sum_rating', 'desc')
            ->limit(3)
            ->whereNotNull('ratings_sum_rating')
            ->get();

        return FoodTruckResource::collection($trucks);
    }

    public function menu(FoodTruck $truck) {
        return MenuItemResource::collection(
            $truck->availableItems()->get()
        );
    }

    public function rate(Request $request, FoodTruck $truck) {
        $data = $request->validate([
            'rating'  => 'required|numeric|min:1|max:5',
            'comment' => 'sometimes|string',
        ]);

        $truck->ratings()->create(array_merge($data, ['ip' => $request->ip()]));

        return response()->json(['message' => 'Thank you for your rating!']);
    }
}
