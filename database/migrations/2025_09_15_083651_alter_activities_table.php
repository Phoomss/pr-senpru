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
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn([
                'activity_name_th',
                'activity_name_en',
                'description_th',
                'description_en',
                'start_date',
                'end_date',
                'location_th',
                'location_en',
                'budget',
                'organizer_th',
                'organizer_en',
            ]);

            $table->foreignId('program_id')->constrained('programs', 'program_id');
            $table->string('title_th');
            $table->text('descript_th')->nullable();
            $table->date('activity_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropForeign(['program_id']);
            $table->dropColumn([
                'program_id',
                'title_th',
                'descript_th',
                'activity_date',
            ]);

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
        });
    }
};
