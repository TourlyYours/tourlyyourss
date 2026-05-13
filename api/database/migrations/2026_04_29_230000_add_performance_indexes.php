<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agency_packages', function (Blueprint $table) {
            $table->index(
                ['visibility_status', 'moderation_status', 'is_featured', 'created_at'],
                'agency_packages_visibility_moderation_featured_created_idx'
            );
        });

        Schema::table('destinations', function (Blueprint $table) {
            $table->index(
                ['moderation_status', 'region', 'is_featured', 'province'],
                'destinations_moderation_region_featured_province_idx'
            );
            $table->index(
                ['moderation_status', 'province', 'city', 'is_featured'],
                'destinations_moderation_province_city_featured_idx'
            );
        });

        Schema::table('itineraries', function (Blueprint $table) {
            $table->index(
                ['visibility', 'moderation_status', 'approved_at'],
                'itineraries_visibility_moderation_approved_at_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('agency_packages', function (Blueprint $table) {
            $table->dropIndex('agency_packages_visibility_moderation_featured_created_idx');
        });

        Schema::table('destinations', function (Blueprint $table) {
            $table->dropIndex('destinations_moderation_region_featured_province_idx');
            $table->dropIndex('destinations_moderation_province_city_featured_idx');
        });

        Schema::table('itineraries', function (Blueprint $table) {
            $table->dropIndex('itineraries_visibility_moderation_approved_at_idx');
        });
    }
};
