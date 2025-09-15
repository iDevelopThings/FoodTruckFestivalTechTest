<?php

use App\Models\FoodTruck;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() : void {
        Schema::create('food_truck_ratings', function (Blueprint $table) {
            $table->id();
            $table->string('ip');
            $table->integer('rating');
            $table->longText('comment')->nullable();
            $table->foreignIdFor(FoodTruck::class)->constrained('food_trucks')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down() : void {
        Schema::dropIfExists('food_truck_ratings');
    }
};
