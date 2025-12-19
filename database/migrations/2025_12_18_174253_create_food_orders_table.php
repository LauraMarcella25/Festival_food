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
        Schema::create('food_orders', function (Blueprint $table) {
            $table->bigIncrements('food_order_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('festival_id');
            $table->decimal('total_price', 12, 2);
            $table->string('status')->default('pending');
            $table->timestamp('created_at')->nullable();

            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('festival_id')
                ->references('festival_id')
                ->on('festivals')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_orders');
    }
};
