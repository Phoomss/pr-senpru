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
        Schema::create('activities', function (Blueprint $table) {
            $table->id('activity_id');
            $table->string('activity_name_th');
            $table->string('activity_name_en')->nullable();
            $table->text('description_th')->nullable();
            $table->text('description_en')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->string('location_th')->nullable();
            $table->string('location_en')->nullable();
            $table->decimal('budget', 10, 2)->nullable();
            $table->string('organizer_th')->nullable();
            $table->string('organizer_en')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
