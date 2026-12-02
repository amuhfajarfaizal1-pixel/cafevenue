<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('venue_areas', 'photo_path')) {
            Schema::table('venue_areas', function (Blueprint $table) {
                $table->string('photo_path')->nullable()->after('illustration_kind');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('venue_areas', 'photo_path')) {
            Schema::table('venue_areas', function (Blueprint $table) {
                $table->dropColumn('photo_path');
            });
        }
    }
};
