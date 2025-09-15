<?php

namespace App\Http\Controllers;

use App\Http\Resources\FoodTruckResource;
use App\Http\Resources\MenuItemResource;
use App\Models\FoodTruck;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request) {
        $data = $request->validate(['query' => 'required|string']);

        $trucks = FoodTruck::query()
            ->whereLike('name', '%' . $data['query'] . '%')
            ->limit(5)
            ->get();

        $menuItems = MenuItem::query()
            ->whereLike('name', '%' . $data['query'] . '%')
            ->limit(5)
            ->get();

        // Kind of hard to "rank" our two data sets, whilst also returning their data in json form
        // We could do something like below, which would rank better, but we can't output all data easily

        // $results = DB::table('food_trucks')
        //     ->select('id', 'name', DB::raw("'truck' as type"))
        //     ->where('name', 'like', "%{$data['query']}%")
        //     ->unionAll(
        //         DB::table('menu_items')
        //             ->select('id', 'name', DB::raw("'menu_item' as type"))
        //             ->where('name', 'like', "%{$data['query']}%")
        //     )
        //     ->limit(10)
        //     ->get();


        return response()->json([
            'trucks' => FoodTruckResource::collection($trucks),
            'items'  => MenuItemResource::collection($menuItems),
        ]);

    }
}
