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
        if (Schema::hasTable('kecamatan_potentials') && ! Schema::hasColumn('kecamatan_potentials', 'deleted_at')) {
            Schema::table('kecamatan_potentials', function (Blueprint $table) {
                $table->softDeletes()->after('updated_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('kecamatan_potentials') && Schema::hasColumn('kecamatan_potentials', 'deleted_at')) {
            Schema::table('kecamatan_potentials', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
