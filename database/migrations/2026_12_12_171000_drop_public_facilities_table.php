<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('public_facilities');
    }

    public function down(): void
    {
        // Tabel fasilitas umum dihapus dari cakupan CMS Kecamatan.
    }
};
