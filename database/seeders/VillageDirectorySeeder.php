<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use App\Models\VillageDirectory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VillageDirectorySeeder extends Seeder
{
    /**
     * Seed 80 desa dan kelurahan binaan di 9 kecamatan Kabupaten Sinjai dari database/data/spatial.json.
     */
    public function run(): void
    {
        $path = database_path('data/spatial.json');
        if (! is_file($path)) {
            return;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $kecamatans = Kecamatan::withTrashed()->get()->keyBy('slug');

        foreach ($decoded['kecamatan'] ?? [] as $kecItem) {
            $kecSlug = $kecItem['slug'] ?? null;
            $kecamatan = is_string($kecSlug) ? $kecamatans->get($kecSlug) : null;
            if (! $kecamatan) {
                continue;
            }

            $index = 0;
            foreach ($kecItem['areas'] ?? [] as $name => $area) {
                $type = (string) ($area['type'] ?? 'desa');
                $domain = (string) ($area['domain'] ?? '');
                $slug = Str::slug($type.'-'.$name);
                $attributes = [
                    'name' => $name,
                    'type' => $type,
                    'website_url' => $domain !== '' ? 'https://'.$domain : null,
                    'order' => ++$index,
                    'is_active' => true,
                    'deleted_at' => null,
                ];

                if (is_numeric($area['area_sq_km'] ?? null)) {
                    $attributes['area_sq_km'] = $area['area_sq_km'];
                }

                if (is_array($area['geojson'] ?? null)) {
                    $attributes['geojson'] = json_encode($area['geojson'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                }

                VillageDirectory::withoutGlobalScopes()->withTrashed()->updateOrCreate(
                    ['kecamatan_id' => $kecamatan->id, 'slug' => $slug],
                    $attributes
                );
            }
        }
    }
}
