<?php

namespace App\Console\Commands;

use App\Models\FoodTruck;
use App\Models\MenuItem;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\LazyCollection;
use Request;

class ImportDataCommand extends Command
{
    protected $signature = 'import:data';

    protected $description = 'Imports truck & menu item data from CSV files';


    /** @var array<string, FoodTruck> */
    private array $trucks = [];


    public function handle() : void {

        // Steps:
        // - First we'll process the csv file using lazy collections & generators(we don't know how big it'll be)
        // - For each truck, we'll validate its values, for ex, checking email is valid
        // - We'll then update or insert the truck into the database

        // Now we have a list of all trucks we're operating on
        // - We'll now load all menu items with a similar approach
        // - Run any validation
        // - Ensure we have truck for each menu item truck name defined in the csv
        // - Insert or update the menu item in the db

        $this->processTrucks();
        $this->processMenuItems();

        $this->generateDietaryScore();
    }

    private function processTrucks() {
        LazyCollection::make(function () {
            $handle = fopen(base_path('.tech_test/trucks.csv'), 'r');
            while (($row = fgets($handle)) !== false) {
                yield $row;
            }
        })
            ->skip(1)
            ->each(function ($row, $key) {

                $columns = explode(',', $row);

                $data = [
                    'name'        => $columns[0],
                    'owner_name'  => $columns[1],
                    'food_type'   => $columns[2],
                    'description' => $columns[3],
                    'email'       => $columns[4],
                    'prep_time'   => $columns[5],
                ];

                $validator = Validator::make($data, [
                    'name'        => 'required|string',
                    'owner_name'  => 'required|string',
                    'food_type'   => 'required|string',
                    'description' => 'required|string',
                    'email'       => 'required|email',
                    'prep_time'   => 'required|numeric',
                ]);

                if ($validator->fails()) {
                    $error = $validator->errors()->first();
                    $this->error("Failed to process truck row $key: $error");
                    return;
                }

                $data = $validator->validated();

                $foodTruck = FoodTruck::updateOrCreate([
                    'name'  => $data['name'],
                    'email' => $data['email'],
                ], $data);

                $this->info("Processed truck: {$data['name']}");

                $this->trucks[$foodTruck->name] = $foodTruck;
            });

        $this->info("Processed all trucks.");
    }

    private function processMenuItems() {
        LazyCollection::make(function () {
            $handle = fopen(base_path('.tech_test/menu_items.csv'), 'r');
            while (($row = fgets($handle)) !== false) {
                yield $row;
            }
        })
            ->skip(1)
            ->each(function ($row, $key) {
                $columns = explode(',', $row);

                $data = [
                    'truck_name'    => $columns[0],
                    'name'          => $columns[1],
                    'price'         => filter_var($columns[2], FILTER_VALIDATE_FLOAT),
                    'category'      => $columns[3],
                    'is_vegetarian' => filter_var($columns[4], FILTER_VALIDATE_BOOLEAN),
                    'is_available'  => filter_var($columns[5], FILTER_VALIDATE_BOOLEAN),
                ];

                $validator = Validator::make($data, [
                    'truck_name'    => 'required|string',
                    'name'          => 'required|string',
                    'price'         => 'required|numeric',
                    'category'      => 'required|string',
                    'is_vegetarian' => 'required|boolean',
                    'is_available'  => 'required|boolean',
                ]);

                if ($validator->fails()) {
                    $error = $validator->errors()->first();
                    $this->error("Failed to process menu item row $key: $error");
                    return;
                }

                $data = $validator->validated();

                // We got to ensure the truck for this menu item exists
                if (!isset($this->trucks[$data['truck_name']])) {

                    // Maybe it doesn't exist in our dataset, but does exist in the database?
                    if ($potentialTruck = FoodTruck::where('name', $data['truck_name'])->first()) {
                        $this->trucks[$data['truck_name']] = $potentialTruck;
                    } else {
                        $this->error("Cannot process menu item row $row '{$data['name']}': Truck '{$data['truck_name']}' not found");
                        return;
                    }

                }

                $truck = $this->trucks[$data['truck_name']];

                $data['food_truck_id'] = $truck->id;
                // We also want to store prices in cents
                $data['price'] = $data['price'] * 100;

                unset($data['truck_name']);

                MenuItem::updateOrCreate([
                    'name'          => $data['name'],
                    'food_truck_id' => $truck->id,
                ], $data);

                $this->info("Processed menu item: {$data['name']}");
            });
    }

    /**
     * We could potentially optimize updates using batch updates/more efficient selects
     * But ultimately I chose to keep it simple and move on.
     */
    private function generateDietaryScore() : void {
        foreach (FoodTruck::cursor() as $truck) {
            $totalItems      = $truck->availableItems()->count();
            $totalVegetarian = $truck->availableItems()->where('is_vegetarian', true)->count();

            $priceSum = $truck->availableItems()->sum('price');
            $priceMin = $truck->availableItems()->min('price');
            $priceMax = $truck->availableItems()->max('price');

            $vegPct   = $totalItems > 0 ? ($totalVegetarian / $totalItems) : 0;
            $avgPrice = $totalItems > 0 ? ($priceSum / $totalItems) : 0;

            // Normalize price score (lower = better).
            $priceScore =
                $priceMin > $priceMax
                    ? 1 - min(max(($avgPrice - $priceMin) / ($priceMax - $priceMin), 0), 1)
                    : 1;

            // Weighted score: 50% vegetarian friendliness + 50% affordability
            $dietaryScore = ($vegPct * 0.5 + $priceScore * 0.5) * 100;

            $truck->dietary_score = $dietaryScore;
            $truck->save();
        }
    }
}
