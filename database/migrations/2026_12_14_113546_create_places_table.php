<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('place_types', function (Blueprint $table) {
            $table->id();
            $table->string('place_type')->unique();
        });

        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('city', 100);
            $table->string('street', 150);
            $table->string('postal_code', 10);
            $table->string('number', 20);
            $table->string('contact', 100);
            $table->string('door', 20)->nullable();
            $table->string('floor', 20)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('place_type_id')
                ->nullable()
                ->constrained('place_types')
                ->nullOnDelete();
            $table->timestamps();

            $table->unique(
                [
                    'name',
                    'place_type_id',
                    'city',
                    'street',
                    'postal_code',
                    'number',
                    'door',
                    'floor',
                ],
                'places_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
        Schema::dropIfExists('place_types');
    }
};
