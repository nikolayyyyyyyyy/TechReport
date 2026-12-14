<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('place_type', 30);
            $table->string('city', 255);
            $table->string('street', 255);
            $table->string('postal_code', 20);
            $table->string('number', 10);
            $table->string('contact', 20);
            $table->string('door', 5)->nullable();
            $table->string('floor', 10)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['place_type', 'city', 'street', 'postal_code', 'number', 'floor', 'contact', 'door'], 'unique_place');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
