<?php

namespace App\Console\Commands;

use App\Models\Kecamatan;
use App\Models\VillageDirectory;
use App\Services\TenantContext;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class SyncVillageFeedsCommand extends Command
{
    public const CACHE_KEY = 'village_rss_feed_items';

    private const MAX_ITEMS_PER_SOURCE = 2;

    private const MAX_TOTAL_ITEMS = 6;

    protected $signature = 'kecamatan:sync-feeds
        {--slug= : Slug kecamatan tertentu yang feed beritanya akan disinkronkan}';

    protected $description = 'Ambil dan cache berita terbaru dari RSS /feed portal desa dan kelurahan binaan';

    public function handle(TenantContext $tenantContext): int
    {
        $slug = trim((string) $this->option('slug'));
        $verifySsl = (bool) config('services.official_transfer.verify_ssl', true);

        $kecamatans = $slug !== ''
            ? Kecamatan::query()->where('slug', $slug)->get()
            : Kecamatan::query()->where('is_active', true)->orderBy('name')->get();

        if ($kecamatans->isEmpty()) {
            $this->error($slug !== ''
                ? "Kecamatan dengan slug '{$slug}' tidak ditemukan."
                : 'Tidak ada kecamatan aktif.');

            return self::FAILURE;
        }

        $previousTenant = $tenantContext->get();

        try {
            foreach ($kecamatans as $kecamatan) {
                $tenantContext->set($kecamatan);
                $items = [];

                $directories = VillageDirectory::query()
                    ->where('is_active', true)
                    ->whereNotNull('website_url')
                    ->orderBy('name')
                    ->get();

                foreach ($directories as $directory) {
                    $baseUrl = rtrim(trim((string) $directory->website_url), '/');
                    if (! preg_match('#^https?://[^/\s]+#i', $baseUrl)) {
                        continue;
                    }

                    $sourceLabel = ($directory->type === 'kelurahan' ? 'Kel. ' : 'Desa ').$directory->name;
                    foreach ($this->fetchFeedItems($baseUrl.'/feed', $sourceLabel, $verifySsl) as $entry) {
                        $items[] = $entry;
                    }
                }

                usort($items, fn (array $a, array $b): int => $b['timestamp'] <=> $a['timestamp']);
                $topItems = array_slice($items, 0, self::MAX_TOTAL_ITEMS);

                if ($topItems !== []) {
                    Cache::forever($tenantContext->cacheKey(self::CACHE_KEY), $topItems);
                }

                $this->info("[{$kecamatan->slug}] Tersimpan ".count($topItems).' berita dari feed desa/kelurahan.');
            }
        } finally {
            $tenantContext->set($previousTenant);
        }

        return self::SUCCESS;
    }

    /**
     * @return list<array{title: string, url: string, source: string, published_at: string, timestamp: int}>
     */
    private function fetchFeedItems(string $feedUrl, string $sourceLabel, bool $verifySsl): array
    {
        try {
            $response = Http::timeout(5)
                ->withOptions(['verify' => $verifySsl])
                ->accept('application/rss+xml, application/xml, text/xml')
                ->get($feedUrl);

            if (! $response->successful()) {
                return [];
            }

            $body = $response->body();
            if ($body === '' || strlen($body) > 512 * 1024) {
                return [];
            }

            $prevErrors = libxml_use_internal_errors(true);
            $xml = simplexml_load_string($body, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
            libxml_clear_errors();
            libxml_use_internal_errors($prevErrors);

            if ($xml === false || ! isset($xml->channel->item)) {
                return [];
            }

            $results = [];
            foreach ($xml->channel->item as $item) {
                $title = trim(html_entity_decode(strip_tags((string) ($item->title ?? '')), ENT_QUOTES, 'UTF-8'));
                $link = trim((string) ($item->link ?? ''));

                if ($title === '' || ! preg_match('#^https?://#i', $link)) {
                    continue;
                }

                try {
                    $date = Carbon::parse((string) ($item->pubDate ?? 'now'));
                } catch (Throwable) {
                    continue;
                }

                $results[] = [
                    'title' => mb_substr($title, 0, 160),
                    'url' => $link,
                    'source' => $sourceLabel,
                    'published_at' => $date->toIso8601String(),
                    'timestamp' => $date->getTimestamp(),
                ];

                if (count($results) >= self::MAX_ITEMS_PER_SOURCE) {
                    break;
                }
            }

            return $results;
        } catch (Throwable) {
            return [];
        }
    }
}
