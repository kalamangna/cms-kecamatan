<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use App\Services\TenantContext;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data inti produksi yang bersih untuk instalasi multi-tenant kecamatan.
     */
    public function run(): void
    {
        // Cegah pengiriman notifikasi Telegram selama proses seeding database
        config(['services.telegram-bot-api.chat_id' => null]);

        $this->call([
            KecamatanSeeder::class,
            VillageDirectorySeeder::class,
        ]);

        $defaultKecamatan = Kecamatan::where('slug', 'sinjai-utara')->first()
            ?? Kecamatan::orderBy('id')->first();

        if ($defaultKecamatan) {
            app(TenantContext::class)->set($defaultKecamatan);
        }

        $this->call([
            DefaultDataSeeder::class,
            SettingSeeder::class,
            MasterCategorySeeder::class,
            ServiceSeeder::class,
        ]);
    }
}
