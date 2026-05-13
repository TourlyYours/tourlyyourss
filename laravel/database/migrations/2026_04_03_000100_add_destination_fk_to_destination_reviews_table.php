<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destination_reviews', function (Blueprint $table) {
            $table
                ->foreign('destination_id')
                ->references('id')
                ->on('destinations')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('destination_reviews', function (Blueprint $table) {
            $table->dropForeign(['destination_id']);
        });
    }
};

