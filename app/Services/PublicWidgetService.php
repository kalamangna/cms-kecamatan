<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PublicWidgetService
{
    private const DEFAULT_ADM4_CODE = '73.07.05.1003';

    private const DEFAULT_PRAYER_CITY_ID = '2616';

    /**
     * Tentukan kode wilayah BMKG (adm4) dari database/data/spatial.json.
     */
    public function resolveAdm4Code(?string $villageName = null, ?string $districtName = null): string
    {
        $path = __DIR__.'/../../database/data/spatial.json';
        if (! is_file($path)) {
            return self::DEFAULT_ADM4_CODE;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $villageKey = (string) preg_replace('/[^a-z0-9]/u', '', mb_strtolower((string) preg_replace('/^(desa|kelurahan|pulau)\s+/iu', '', trim((string) $villageName))));
        $districtKey = (string) preg_replace('/[^a-z0-9]/u', '', mb_strtolower((string) preg_replace('/^kecamatan\s+/iu', '', trim((string) $districtName))));
        $capitalCode = null;
        $villageFallback = null;

        foreach ($decoded['kecamatan'] ?? [] as $kecName => $kecData) {
            $kecKey = (string) preg_replace('/[^a-z0-9]/u', '', mb_strtolower((string) $kecName));

            if ($districtKey !== '' && $kecKey === $districtKey && is_string($kecData['capital_adm4_code'] ?? null)) {
                $capitalCode = $kecData['capital_adm4_code'];
            }

            if ($villageKey === '') {
                continue;
            }

            foreach ($kecData['areas'] ?? [] as $areaName => $area) {
                $adm4 = $area['adm4_code'] ?? null;
                if (! is_string($adm4) || $adm4 === '') {
                    continue;
                }

                $areaKey = (string) preg_replace('/[^a-z0-9]/u', '', mb_strtolower((string) preg_replace('/^pulau\s+/iu', '', (string) $areaName)));
                if ($areaKey !== $villageKey) {
                    continue;
                }

                if ($districtKey !== '' && $kecKey === $districtKey) {
                    return $adm4;
                }

                $villageFallback ??= $adm4;
            }
        }

        return $villageFallback ?? $capitalCode ?? self::DEFAULT_ADM4_CODE;
    }

    /**
     * Ambil prakiraan cuaca terkini dari BMKG berdasarkan kode wilayah adm4.
     *
     * @return array<string, mixed>|null
     */
    public function getWeather(?string $adm4Code = null): ?array
    {
        $code = trim((string) ($adm4Code ?: self::DEFAULT_ADM4_CODE));
        if ($code === '') {
            $code = self::DEFAULT_ADM4_CODE;
        }

        $cacheKey = 'widget_bmkg_weather_kec_'.$code;
        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);

            return is_array($cached) ? $cached : null;
        }

        try {
            $response = Http::timeout(2)->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
                'adm4' => $code,
            ]);

            if (! $response->successful()) {
                Cache::put($cacheKey, false, now()->addMinutes(2));

                return null;
            }

            $json = $response->json();
            $location = data_get($json, 'lokasi');
            $chunks = data_get($json, 'data.0.cuaca', []);

            $slots = [];
            foreach ($chunks as $daySlots) {
                if (is_array($daySlots)) {
                    foreach ($daySlots as $slot) {
                        if (is_array($slot)) {
                            $slots[] = $slot;
                        }
                    }
                }
            }

            if ($slots === []) {
                Cache::put($cacheKey, false, now()->addMinutes(2));

                return null;
            }

            $nowTs = Carbon::now('Asia/Makassar')->timestamp;
            usort($slots, function (array $a, array $b) use ($nowTs): int {
                $diffA = abs(Carbon::parse($a['local_datetime'] ?? 'now', 'Asia/Makassar')->timestamp - $nowTs);
                $diffB = abs(Carbon::parse($b['local_datetime'] ?? 'now', 'Asia/Makassar')->timestamp - $nowTs);

                return $diffA <=> $diffB;
            });

            $current = $slots[0];
            $kecamatanName = trim((string) data_get($location, 'kecamatan'));
            $areaName = $kecamatanName !== '' ? 'Kecamatan '.$kecamatanName : 'Kabupaten Sinjai';

            $result = [
                'location' => $areaName,
                'weather_desc' => (string) ($current['weather_desc'] ?? 'Cerah Berawan'),
                'temp' => (int) ($current['t'] ?? 0),
                'humidity' => (int) ($current['hu'] ?? 0),
                'wind_speed' => str_replace('.', ',', (string) ($current['ws'] ?? 0)),
                'image' => (string) ($current['image'] ?? ''),
                'local_datetime' => ! empty($current['local_datetime'])
                    ? Carbon::parse($current['local_datetime'], 'Asia/Makassar')->locale('id')->translatedFormat('d M Y, H:i').' WITA'
                    : '',
            ];

            Cache::put($cacheKey, $result, now()->addMinutes(30));

            return $result;
        } catch (\Throwable) {
            Cache::put($cacheKey, false, now()->addMinutes(2));

            return null;
        }
    }

    /**
     * Ambil data gempa bumi terbaru dari BMKG.
     *
     * @return array<string, string>|null
     */
    public function getLatestQuake(): ?array
    {
        $cacheKey = 'widget_bmkg_quake';
        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);

            return is_array($cached) ? $cached : null;
        }

        try {
            $response = Http::timeout(2)->get('https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json');

            if (! $response->successful()) {
                Cache::put($cacheKey, false, now()->addMinutes(2));

                return null;
            }

            $quake = data_get($response->json(), 'Infogempa.gempa');
            if (! is_array($quake) || empty($quake['Magnitude'])) {
                Cache::put($cacheKey, false, now()->addMinutes(2));

                return null;
            }

            $formattedTime = ! empty($quake['DateTime'])
                ? Carbon::parse($quake['DateTime'])->setTimezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y, H:i').' WITA'
                : trim(($quake['Tanggal'] ?? '').' '.($quake['Jam'] ?? ''));

            $result = [
                'date' => ! empty($quake['DateTime'])
                    ? Carbon::parse($quake['DateTime'])->setTimezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y')
                    : (string) ($quake['Tanggal'] ?? ''),
                'time' => ! empty($quake['DateTime'])
                    ? Carbon::parse($quake['DateTime'])->setTimezone('Asia/Makassar')->locale('id')->translatedFormat('H:i').' WITA'
                    : (string) ($quake['Jam'] ?? ''),
                'datetime' => $formattedTime,
                'magnitude' => str_replace('.', ',', (string) ($quake['Magnitude'] ?? '')),
                'depth' => (string) ($quake['Kedalaman'] ?? ''),
                'region' => (string) ($quake['Wilayah'] ?? ''),
                'potential' => (string) ($quake['Potensi'] ?? ''),
            ];

            Cache::put($cacheKey, $result, now()->addMinutes(15));

            return $result;
        } catch (\Throwable) {
            Cache::put($cacheKey, false, now()->addMinutes(2));

            return null;
        }
    }

    /**
     * Ambil jadwal shalat harian dari API MyQuran (data Kemenag RI).
     *
     * @return array<string, string>|null
     */
    public function getPrayerTimes(?string $cityId = null): ?array
    {
        $id = trim((string) ($cityId ?: self::DEFAULT_PRAYER_CITY_ID));
        if ($id === '') {
            $id = self::DEFAULT_PRAYER_CITY_ID;
        }

        $today = Carbon::now('Asia/Makassar')->format('Y-m-d');
        $cacheKey = "widget_prayer_times_{$id}_{$today}";
        $fallbackKey = "widget_prayer_times_fallback_{$id}";

        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);

            return is_array($cached) ? $cached : null;
        }

        $resolveFallback = function () use ($cacheKey, $fallbackKey): ?array {
            $fallback = Cache::get($fallbackKey);
            $value = is_array($fallback) ? $fallback : false;
            Cache::put($cacheKey, $value, now()->addMinutes(2));

            return is_array($fallback) ? $fallback : null;
        };

        try {
            $response = Http::timeout(5)->get("https://api.myquran.com/v2/sholat/jadwal/{$id}/{$today}");

            if (! $response->successful() || ! data_get($response->json(), 'status')) {
                return $resolveFallback();
            }

            $data = data_get($response->json(), 'data');
            $jadwal = data_get($data, 'jadwal');
            if (! is_array($jadwal) || empty($jadwal['subuh'])) {
                return $resolveFallback();
            }

            $rawLocation = (string) ($data['lokasi'] ?? 'KAB. SINJAI');
            $formattedLocation = ucwords(strtolower(preg_replace('/^KAB\.\s*/i', 'Kabupaten ', $rawLocation) ?? $rawLocation));

            $result = [
                'location' => $formattedLocation,
                'date' => Carbon::now('Asia/Makassar')->locale('id')->translatedFormat('l, d F Y'),
                'subuh' => (string) ($jadwal['subuh'] ?? ''),
                'dzuhur' => (string) ($jadwal['dzuhur'] ?? ''),
                'ashar' => (string) ($jadwal['ashar'] ?? ''),
                'maghrib' => (string) ($jadwal['maghrib'] ?? ''),
                'isya' => (string) ($jadwal['isya'] ?? ''),
            ];

            Cache::put($cacheKey, $result, Carbon::now('Asia/Makassar')->endOfDay());
            // Simpan cadangan 7 hari agar kartu tidak hilang saat API MyQuran sempat timeout.
            Cache::put($fallbackKey, $result, now()->addDays(7));

            return $result;
        } catch (\Throwable) {
            return $resolveFallback();
        }
    }
}
