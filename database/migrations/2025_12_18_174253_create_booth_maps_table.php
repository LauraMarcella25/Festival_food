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
        Schema::create('booth_maps', function (Blueprint $table) {
            $table->bigIncrements('map_id');
            $table->unsignedBigInteger('festival_id');
            $table->string('image_url');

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
        Schema::dropIfExists('booth_maps');
    }
};
