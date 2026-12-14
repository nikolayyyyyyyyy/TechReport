<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();

            $table->string('place_type');
            $table->string('city', 100);
            $table->string('street', 150);
            $table->string('postal_code', 10);
            $table->string('number', 20);
            $table->string('contact', 100);

            $table->string('door', 20)->default('');
            $table->string('floor', 20)->default('');

            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(
                [
                    'place_type',
                    'city',
                    'street',
                    'postal_code',
                    'number',
                    'door',
                    'floor'
                ],
                'places_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};