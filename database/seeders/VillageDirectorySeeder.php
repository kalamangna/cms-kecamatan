<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use App\Models\VillageDirectory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VillageDirectorySeeder extends Seeder
{
    /**
     * Seed 80 desa dan kelurahan binaan di 9 kecamatan Kabupaten Sinjai.
     */
    public function run(): void
    {
        $entries = [
            'bulupoddo' => [
                ['name' => 'Bulu Tellue', 'type' => 'desa', 'domain' => 'bulutellue.desa.id'],
                ['name' => 'Duampanuae', 'type' => 'desa', 'domain' => 'duampanuae.desa.id'],
                ['name' => 'Lamatti Riaja', 'type' => 'desa', 'domain' => 'lamattiriaja.desa.id'],
                ['name' => 'Lamatti Riattang', 'type' => 'desa', 'domain' => 'lamattiriattang.desa.id'],
                ['name' => 'Lamatti Riawang', 'type' => 'desa', 'domain' => 'lamattiriawang.desa.id'],
                ['name' => 'Lappacinrana', 'type' => 'desa', 'domain' => 'lappacinrana.desa.id'],
                ['name' => 'Tompobulu', 'type' => 'desa', 'domain' => 'tompobulu.desa.id'],
            ],
            'pulau-sembilan' => [
                ['name' => 'Pulau Buhung Pitue', 'type' => 'desa', 'domain' => 'buhungpitue.desa.id'],
                ['name' => 'Pulau Harapan', 'type' => 'desa', 'domain' => 'pulauharapan.desa.id'],
                ['name' => 'Pulau Padaelo', 'type' => 'desa', 'domain' => 'pulaupadaelo.desa.id'],
                ['name' => 'Pulau Persatuan', 'type' => 'desa', 'domain' => 'pulaupersatuan.desa.id'],
            ],
            'sinjai-barat' => [
                ['name' => 'Arabika', 'type' => 'desa', 'domain' => 'arabika-sinjaibarat.desa.id'],
                ['name' => 'Barania', 'type' => 'desa', 'domain' => 'barania.desa.id'],
                ['name' => 'Bonto Salama', 'type' => 'desa', 'domain' => 'bontosalama.desa.id'],
                ['name' => 'Botolempangan', 'type' => 'desa', 'domain' => 'botolempangan.desa.id'],
                ['name' => 'Gunung Perak', 'type' => 'desa', 'domain' => 'gunungperak.desa.id'],
                ['name' => 'Terasa', 'type' => 'desa', 'domain' => 'terasa-sinjaibarat.desa.id'],
                ['name' => 'Turungan Baji', 'type' => 'desa', 'domain' => 'turunganbaji.desa.id'],
                ['name' => 'Balakia', 'type' => 'kelurahan', 'domain' => 'balakia.sinjaikab.go.id'],
                ['name' => 'Tassililu', 'type' => 'kelurahan', 'domain' => 'tassililu.sinjaikab.go.id'],
            ],
            'sinjai-borong' => [
                ['name' => 'Barambang', 'type' => 'desa', 'domain' => 'barambang.desa.id'],
                ['name' => 'Batu Belerang', 'type' => 'desa', 'domain' => 'batubelerang.desa.id'],
                ['name' => 'Biji Nangka', 'type' => 'desa', 'domain' => 'bijinangka.desa.id'],
                ['name' => 'Bonto Katute', 'type' => 'desa', 'domain' => 'bontokatute.desa.id'],
                ['name' => 'Bonto Sinala', 'type' => 'desa', 'domain' => 'bontosinala-sinjai.desa.id'],
                ['name' => 'Bonto Tengnga', 'type' => 'desa', 'domain' => 'bontotengnga.desa.id'],
                ['name' => 'Kassi Buleng', 'type' => 'desa', 'domain' => 'kassibuleng.desa.id'],
                ['name' => 'Pasir Putih', 'type' => 'kelurahan', 'domain' => 'pasirputih.sinjaikab.go.id'],
            ],
            'sinjai-selatan' => [
                ['name' => 'Alenangka', 'type' => 'desa', 'domain' => 'alenangka.desa.id'],
                ['name' => 'Aska', 'type' => 'desa', 'domain' => 'aska.desa.id'],
                ['name' => 'Bulukamase', 'type' => 'desa', 'domain' => 'bulukamase.desa.id'],
                ['name' => 'Gareccing', 'type' => 'desa', 'domain' => 'gareccingdesa.id'],
                ['name' => 'Palae', 'type' => 'desa', 'domain' => 'palae.desa.id'],
                ['name' => 'Palangka', 'type' => 'desa', 'domain' => 'palangka.desa.id'],
                ['name' => 'Polewali', 'type' => 'desa', 'domain' => 'polewali-sinjai.desa.id'],
                ['name' => 'Puncak', 'type' => 'desa', 'domain' => 'puncak-sinjaiselatan.desa.id'],
                ['name' => 'Songing', 'type' => 'desa', 'domain' => 'songing.desa.id'],
                ['name' => 'Talle', 'type' => 'desa', 'domain' => 'talle-sinjai.desa.id'],
                ['name' => 'Sangiasseri', 'type' => 'kelurahan', 'domain' => 'sangiasseri.sinjaikab.go.id'],
            ],
            'sinjai-tengah' => [
                ['name' => 'Baru', 'type' => 'desa', 'domain' => 'baru-sinjai.desa.id'],
                ['name' => 'Bonto', 'type' => 'desa', 'domain' => 'bonto.desa.id'],
                ['name' => 'Gantarang', 'type' => 'desa', 'domain' => 'gantarang-sinjaitengah.desa.id'],
                ['name' => 'Kanrung', 'type' => 'desa', 'domain' => 'kanrung.desa.id'],
                ['name' => 'Kompang', 'type' => 'desa', 'domain' => 'kompang.desa.id'],
                ['name' => 'Mattunreng Tellue', 'type' => 'desa', 'domain' => 'mattunrengtellue.desa.id'],
                ['name' => 'Pattongko', 'type' => 'desa', 'domain' => 'pattongko-sinjaitengah.desa.id'],
                ['name' => 'Saohiring', 'type' => 'desa', 'domain' => 'saohiring.desa.id'],
                ['name' => 'Saotanre', 'type' => 'desa', 'domain' => 'saotanre.desa.id'],
                ['name' => 'Saotengnga', 'type' => 'desa', 'domain' => 'saotengnga.desa.id'],
                ['name' => 'Samaenre', 'type' => 'kelurahan', 'domain' => 'samaenre.sinjaikab.go.id'],
            ],
            'sinjai-timur' => [
                ['name' => 'Biroro', 'type' => 'desa', 'domain' => 'biroro.desa.id'],
                ['name' => 'Bongki Lengkese', 'type' => 'desa', 'domain' => 'bongkilengkese-sinjai.desa.id'],
                ['name' => 'Kaloling', 'type' => 'desa', 'domain' => 'kaloling.desa.id'],
                ['name' => 'Kampala', 'type' => 'desa', 'domain' => 'kampala-sinjaitimur.desa.id'],
                ['name' => 'Lasiai', 'type' => 'desa', 'domain' => 'lasiai.desa.id'],
                ['name' => 'Panaikang', 'type' => 'desa', 'domain' => 'panaikang.desa.id'],
                ['name' => 'Pasimarannu', 'type' => 'desa', 'domain' => 'pasimarannu-sinjai.desa.id'],
                ['name' => 'Pattalassang', 'type' => 'desa', 'domain' => 'pattalassang.desa.id'],
                ['name' => 'Salohe', 'type' => 'desa', 'domain' => 'salohe.desa.id'],
                ['name' => 'Sanjai', 'type' => 'desa', 'domain' => 'sanjai.desa.id'],
                ['name' => 'Saukang', 'type' => 'desa', 'domain' => 'saukang-sinjai.desa.id'],
                ['name' => 'Tongke-Tongke', 'type' => 'desa', 'domain' => 'tongketongke.desa.id'],
                ['name' => 'Samataring', 'type' => 'kelurahan', 'domain' => 'samataring.sinjaikab.go.id'],
            ],
            'sinjai-utara' => [
                ['name' => 'Alehanuae', 'type' => 'kelurahan', 'domain' => 'alehanuae.sinjaikab.go.id'],
                ['name' => 'Balangnipa', 'type' => 'kelurahan', 'domain' => 'balangnipa.sinjaikab.go.id'],
                ['name' => 'Biringere', 'type' => 'kelurahan', 'domain' => 'biringere.sinjaikab.go.id'],
                ['name' => 'Bongki', 'type' => 'kelurahan', 'domain' => 'bongki.sinjaikab.go.id'],
                ['name' => 'Lamatti Rilau', 'type' => 'kelurahan', 'domain' => 'lamattirilau.sinjaikab.go.id'],
                ['name' => 'Lappa', 'type' => 'kelurahan', 'domain' => 'lappa.sinjaikab.go.id'],
            ],
            'tellu-limpoe' => [
                ['name' => 'Bua', 'type' => 'desa', 'domain' => 'bua-sinjai.desa.id'],
                ['name' => 'Era Baru', 'type' => 'desa', 'domain' => 'erabaru-sinjai.desa.id'],
                ['name' => 'Kalobba', 'type' => 'desa', 'domain' => 'kalobba.desa.id'],
                ['name' => 'Lembang Lohe', 'type' => 'desa', 'domain' => 'lembanglohe-tellulimpoe.desa.id'],
                ['name' => 'Massaile', 'type' => 'desa', 'domain' => 'massaile.desa.id'],
                ['name' => 'Pattongko', 'type' => 'desa', 'domain' => 'pattongko-tellulimpoe.desa.id'],
                ['name' => 'Samaturue', 'type' => 'desa', 'domain' => 'samaturue.desa.id'],
                ['name' => 'Saotengah', 'type' => 'desa', 'domain' => 'saotengah.desa.id'],
                ['name' => 'Sukamaju', 'type' => 'desa', 'domain' => 'sukamaju-sinjai.desa.id'],
                ['name' => 'Tellulimpoe', 'type' => 'desa', 'domain' => 'tellulimpoe-sinjai.desa.id'],
                ['name' => 'Mannanti', 'type' => 'kelurahan', 'domain' => 'mannanti.sinjaikab.go.id'],
            ],
        ];

        $kecamatans = Kecamatan::withTrashed()->get()->keyBy('slug');
        $spatialBySlug = $this->loadSpatialBySlug();

        foreach ($entries as $kecSlug => $items) {
            $kecamatan = $kecamatans->get($kecSlug);
            if (! $kecamatan) {
                continue;
            }

            $areas = $spatialBySlug[$kecSlug]['areas'] ?? [];

            foreach ($items as $index => $item) {
                $slug = Str::slug($item['type'].'-'.$item['name']);
                $attributes = [
                    'name' => $item['name'],
                    'type' => $item['type'],
                    'website_url' => 'https://'.$item['domain'],
                    'order' => $index + 1,
                    'is_active' => true,
                    'deleted_at' => null,
                ];

                if ($spatial = $areas[$item['name']] ?? null) {
                    if (is_numeric($spatial['area_sq_km'] ?? null)) {
                        $attributes['area_sq_km'] = $spatial['area_sq_km'];
                    }

                    if (is_array($spatial['geojson'] ?? null)) {
                        $attributes['geojson'] = json_encode($spatial['geojson'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    }
                }

                VillageDirectory::withoutGlobalScopes()->withTrashed()->updateOrCreate(
                    ['kecamatan_id' => $kecamatan->id, 'slug' => $slug],
                    $attributes
                );
            }
        }
    }

    /**
     * @return array<string, array{areas?: array<string, array{area_sq_km?: float|int|null, geojson?: mixed}>}>
     */
    private function loadSpatialBySlug(): array
    {
        $path = database_path('data/spatial.json');
        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $bySlug = [];

        foreach ($decoded['kecamatan'] ?? [] as $item) {
            if (is_string($item['slug'] ?? null)) {
                $bySlug[$item['slug']] = $item;
            }
        }

        return $bySlug;
    }
}
