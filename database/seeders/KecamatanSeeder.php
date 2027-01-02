<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    /**
     * Seed 9 kecamatan resmi di Kabupaten Sinjai beserta kode, domain, dan unit SIMPEG dari database/data/spatial.json.
     */
    public function run(): void
    {
        $path = database_path('data/spatial.json');
        $decoded = is_file($path) ? json_decode((string) file_get_contents($path), true) : [];

        foreach ($decoded['kecamatan'] ?? [] as $name => $item) {
            if (! is_string($item['slug'] ?? null)) {
                continue;
            }

            Kecamatan::withTrashed()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $name,
                    'code' => $item['code'] ?? null,
                    'domain' => $item['domain'] ?? null,
                    'simpeg_unit_id' => $item['simpeg_unit_id'] ?? null,
                    'is_active' => true,
                    'deleted_at' => null,
                ]
            );
        }
    }
}
