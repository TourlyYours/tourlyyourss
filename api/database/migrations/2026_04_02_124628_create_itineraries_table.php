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
        Schema::create('itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->string('destination_scope')->default('CALABARZON');
            $table->date('trip_start_date')->nullable();
            $table->date('trip_end_date')->nullable();
            $table->unsignedSmallInteger('total_days')->default(1);
            $table->unsignedInteger('budget_min')->nullable();
            $table->unsignedInteger('budget_max')->nullable();
            $table->string('travel_pace')->nullable();
            $table->json('traveler_profile_snapshot')->nullable();
            $table->json('ai_context')->nullable();
            $table->json('estimated_budget')->nullable();
            $table->json('recommendation_vector')->nullable();
            $table->string('visibility')->default('private')->index();
            $table->string('source_type')->default('ai_generated')->index();
            $table->string('moderation_status')->default('draft')->index();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('itineraries');
    }
};
