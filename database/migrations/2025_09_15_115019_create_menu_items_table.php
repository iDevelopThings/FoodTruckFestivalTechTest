<?php

use App\Models\FoodTruck;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() : void {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(FoodTruck::class)->constrained('food_trucks')->cascadeOnDelete();
            $table->string('name');
            $table->integer('price');
            $table->string('category');
            $table->boolean('is_vegetarian');
            $table->boolean('is_available');

            // If our price is £5, and we want to apply a £1 discount
            // We store £1 here.
            $table->integer('discount_amount')->default(0);

            $table->timestamps();
        });
    }

    public function down() : void {
        Schema::dropIfExists('menu_items');
    }
};
