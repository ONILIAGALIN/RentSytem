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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("user_id");
            $table->unsignedBigInteger("room_id");
            $table->decimal('amount', 10,2);
            $table->string("payment_method")->nullable();
            $table->string("reference_id")->nullable();
            $table->string('label')->nullable();
            $table->date('start_date')->nullable(); // 
            $table->date('leased_until')->nullable(); // 
            $table->unsignedTinyInteger("type")->default(1); //  1 = Rent, 2 = Utilities
            $table->unsignedTinyInteger("status")->default(1); // 1 = pending, 2 = approved, 3 = rejected
            $table->string("receipt")->nullable();
            $table->timestamp("voided_at")->nullable();
            $table->timestamps(); //Date paid

            $table->foreign("room_id")->references("id")->on("rooms");
            $table->foreign("user_id")->references("id")->on("users");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
