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
        Schema::create('agency_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_profile_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('package_type')->nullable();
            $table->unsignedInteger('price_from')->nullable();
            $table->unsignedInteger('price_to')->nullable();
            $table->unsignedSmallInteger('duration_days')->nullable();
            $table->json('destination_coverage')->nullable();
            $table->json('feature_tags')->nullable();
            $table->string('contact_link')->nullable();
            $table->string('visibility_status')->default('draft')->index();
            $table->string('moderation_status')->default('pending')->index();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agency_packages');
    }
};
