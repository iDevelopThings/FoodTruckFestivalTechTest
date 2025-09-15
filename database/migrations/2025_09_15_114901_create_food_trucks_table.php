<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() : void {
        Schema::create('food_trucks', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('owner_name');
            $table->string('food_type');
            $table->longText('description');
            $table->string('email')->unique();
            $table->double('prep_time');
            $table->integer('avg_rating')->default(0);
            $table->double('dietary_score')->default(0);

            /**
             * Store the discounted item id here, so we can reverse the
             * price modification on our menu item
             */
            $table->foreignId('daily_special_id')->nullable()->constrained('menu_items')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down() : void {
        Schema::dropIfExists('food_trucks');
    }
};
