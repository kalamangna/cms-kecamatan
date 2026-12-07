<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('village_potentials') && ! Schema::hasTable('kecamatan_potentials')) {
            Schema::rename('village_potentials', 'kecamatan_potentials');
        }

        Schema::create('village_directories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kecamatan_id')->constrained('kecamatans')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('type', 20)->default('desa');
            $table->string('head_name')->nullable();
            $table->string('website_url')->nullable();
            $table->decimal('area_sq_km', 8, 2)->nullable();
            $table->unsignedInteger('population_count')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['kecamatan_id', 'slug'], 'village_directories_kecamatan_slug_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('village_directories');

        if (Schema::hasTable('kecamatan_potentials') && ! Schema::hasTable('village_potentials')) {
            Schema::rename('kecamatan_potentials', 'village_potentials');
        }
    }
};
