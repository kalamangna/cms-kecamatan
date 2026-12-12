<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('village_directories', function (Blueprint $table) {
            $table->longText('geojson')->nullable()->after('population_count');
        });
    }

    public function down(): void
    {
        Schema::table('village_directories', function (Blueprint $table) {
            $table->dropColumn('geojson');
        });
    }
};
