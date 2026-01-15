<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string("number")->unique(); // 101, // 102
            $table->string("description")->nullable();
            $table->tinyInteger('type'); // 1 = Studio, 2 = Suite, 3 = deluxe
            $table->decimal('price', 10,2);
            $table->string("extension");
            $table->tinyInteger('status')->default(1); // 0 = under construction| 1 = Good Condition | 2 = Occupied | 3 = Occupied but need maintenance
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
