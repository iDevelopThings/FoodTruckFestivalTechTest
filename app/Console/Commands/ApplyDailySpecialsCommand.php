<?php

namespace App\Console\Commands;

use App\Models\FoodTruck;
use Illuminate\Console\Command;

class ApplyDailySpecialsCommand extends Command
{
    protected $signature = 'apply-daily-specials';

    protected $description = 'Update all truck daily specials';

    public function handle() : void {
        /**
         * This could be optimised with batch updates again...
         * I just chose not to over complicate this.
         */

        $percent = config('app.daily_special_percent');

        foreach (FoodTruck::cursor() as $truck) {

            // Clear the discount on the active special
            if ($special = $truck->dailySpecial) {
                $special->discount_amount = 0;
                $special->save();
            }

            // Pick a random item to be the special
            $special = $truck->availableItems()->inRandomOrder()->first();
            if ($special) {
                $special->discount_amount = $special->price * $percent;
                $special->save();

                $truck->daily_special_id = $special->id;
            } else {
                $truck->daily_special_id = null;
            }

            $truck->save();
        }
    }
}
