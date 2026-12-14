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
        Schema::create('visitations', function (Blueprint $table) {
            $table->id();
            $table->string('description', 500)->nullable();
            $table->string('logitude', 50)->nullable();
            $table->string('latitude', 50)->nullable();
            $table->foreignId('place_id')
                ->nullable()
                ->constrained('places')
                ->nullOnDelete();
            $table->foreignId('condition_id')
                ->nullable()
                ->constrained('conditions')
                ->nullOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitations');
    }
};
