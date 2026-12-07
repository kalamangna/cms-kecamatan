<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    /**
     * Seed 9 kecamatan resmi di Kabupaten Sinjai beserta unit_id SIMPEG masing-masing.
     */
    public function run(): void
    {
        $kecamatans = [
            ['name' => 'Sinjai Utara', 'slug' => 'sinjai-utara', 'code' => 'SJU', 'domain' => 'sinjaiutara.sinjaikab.go.id', 'simpeg_unit_id' => '730733'],
            ['name' => 'Sinjai Timur', 'slug' => 'sinjai-timur', 'code' => 'SJT', 'domain' => 'sinjaitimur.sinjaikab.go.id', 'simpeg_unit_id' => '730734'],
            ['name' => 'Sinjai Tengah', 'slug' => 'sinjai-tengah', 'code' => 'SJG', 'domain' => 'sinjaitengah.sinjaikab.go.id', 'simpeg_unit_id' => '730735'],
            ['name' => 'Sinjai Selatan', 'slug' => 'sinjai-selatan', 'code' => 'SJS', 'domain' => 'sinjaiselatan.sinjaikab.go.id', 'simpeg_unit_id' => '730736'],
            ['name' => 'Sinjai Barat', 'slug' => 'sinjai-barat', 'code' => 'SJB', 'domain' => 'sinjaibarat.sinjaikab.go.id', 'simpeg_unit_id' => '730737'],
            ['name' => 'Sinjai Borong', 'slug' => 'sinjai-borong', 'code' => 'SJR', 'domain' => 'sinjaiborong.sinjaikab.go.id', 'simpeg_unit_id' => '730738'],
            ['name' => 'Tellu Limpoe', 'slug' => 'tellu-limpoe', 'code' => 'TLP', 'domain' => 'tellulimpoe.sinjaikab.go.id', 'simpeg_unit_id' => '730739'],
            ['name' => 'Bulupoddo', 'slug' => 'bulupoddo', 'code' => 'BLP', 'domain' => 'bulupoddo.sinjaikab.go.id', 'simpeg_unit_id' => '730740'],
            ['name' => 'Pulau Sembilan', 'slug' => 'pulau-sembilan', 'code' => 'PLS', 'domain' => 'pulausembilan.sinjaikab.go.id', 'simpeg_unit_id' => '730741'],
        ];

        foreach ($kecamatans as $item) {
            Kecamatan::withTrashed()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'code' => $item['code'],
                    'domain' => $item['domain'],
                    'simpeg_unit_id' => $item['simpeg_unit_id'],
                    'is_active' => true,
                    'deleted_at' => null,
                ]
            );
        }
    }
}
