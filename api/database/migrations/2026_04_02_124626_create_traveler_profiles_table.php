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
        Schema::create('traveler_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('personality_type')->nullable();
            $table->string('travel_pace')->nullable();
            $table->string('budget_preference')->nullable();
            $table->string('trip_intensity')->nullable();
            $table->json('activity_preferences')->nullable();
            $table->json('travel_styles')->nullable();
            $table->json('questionnaire_answers')->nullable();
            $table->timestamps();

            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traveler_profiles');
    }
};
