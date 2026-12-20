<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('region', 100);
            $table->softDeletes();
            $table->timestamps();

            // Villages with the same name exist in different regions.
            $table->unique(['name', 'region'], 'cities_unique');
        });

        Schema::create('place_types', function (Blueprint $table) {
            $table->id();
            $table->string('place_type')->unique();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('street', 150);
            $table->string('number', 20);
            $table->string('postal_code', 10);
            $table->string('contact', 100);
            $table->string('door', 20)->nullable();
            $table->string('floor', 20)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('place_type_id')
                ->constrained('place_types');
            $table->foreignId('city_id')
                ->constrained('cities');

            $table->unique(
                [
                    'name',
                    'place_type_id',
                    'city_id',
                    'street',
                    'number'
                ],
                'places_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
        Schema::dropIfExists('place_types');
        Schema::dropIfExists('cities');
    }
};
