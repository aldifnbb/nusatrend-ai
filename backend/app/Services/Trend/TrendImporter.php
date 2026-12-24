<?php

namespace App\Services\Trend;

use App\Models\BusinessProfile;
use App\Models\MarketInsight;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;

class TrendImporter
{
    public function refresh(bool $includeDaily = true): array
    {
        $counts = [];
        if (config('nusatrend.mode') === 'demo') {
            return ['Simulasi' => $this->store($this->demo())];
        }
        if (config('nusatrend.mode') !== 'live') {
            throw new InvalidArgumentException('TREND_MODE harus demo atau live.');
        }
        $areas = BusinessProfile::distinct()->pluck('province')->all();
        $regions = array_intersect_key(config('nusatrend.regions'), array_flip($areas));
        foreach (['Indonesia' => 'ID'] + $regions as $region => $code) {
            $counts[$region] = $this->store($this->google($region, $code === 'ID' ? 'ID' : 'ID-'.$code));
        }
        if ($includeDaily) {
            $counts['Wikipedia ID'] = 0;
            foreach (config('nusatrend.topics') as $category => $topics) {
                foreach (array_slice($topics, 0, 5) as $keyword) {
                    $counts['Wikipedia ID'] += $this->store($this->wikipedia($category, $keyword));
                }
            }
        }

        return $counts;
    }

    private function store(array $rows): int
    {
        // One observation per day and source. Keep earlier IDs referenced by analyses.
        foreach (array_chunk($rows, 80) as $batch) {
            MarketInsight::upsert($batch, [...MarketInsight::TOPIC, 'insight_date'], ['popularity_score', 'volume', 'updated_at']);
        }

        return count($rows);
    }

    private function google(string $region, string $code): array
    {
        try {
            $response = Http::connectTimeout(5)->timeout(10)->get('https://trends.google.com/trending/rss', ['geo' => $code]);
        } catch (ConnectionException) {
            return [];
        }
        if (! $response->ok() || strlen($response->body()) > 2000000) {
            return [];
        }
        $xml = simplexml_load_string($response->body(), \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        if (! $xml || ! isset($xml->channel->item)) {
            return [];
        }
        $rows = [];
        foreach ($xml->channel->item as $item) {
            $keyword = Str::squish(strip_tags((string) $item->title));
            $traffic = strtoupper((string) $item->children('ht', true)->approx_traffic);
            $time = strtotime((string) $item->pubDate);
            if (! $time || $time < now()->subDays(3)->timestamp || $time > now()->addHour()->timestamp ||
                ! $keyword || mb_strlen($keyword) > 150 || ! preg_match('/^([0-9,]+)([KM]?)\+?$/', $traffic, $match)) {
                continue;
            }
            $volume = (int) str_replace(',', '', $match[1]) * match ($match[2]) {
                'K' => 1000,'M' => 1000000,default => 1
            };
            if ($volume < 1 || $volume > 1000000000) {
                continue;
            }
            $category = 'Umum';
            foreach (config('nusatrend.topics') as $label => $topics) {
                foreach ($topics as $term) {
                    if (preg_match('/\b'.preg_quote($term, '/').'\b/iu', $keyword)) {
                        $category = $label;
                        break 2;
                    }
                }
            }
            $rows[mb_strtolower($keyword)] = [
                'keyword' => $keyword, 'region' => $region, 'category' => $category, 'source' => 'Google Trends',
                'popularity_score' => min(100, round(17 * log10($volume + 1))),
                'volume' => $volume, 'insight_date' => today()->toDateString(),
            ];
        }

        return array_values($rows);
    }

    private function wikipedia(string $category, string $keyword): array
    {
        $article = rawurlencode(str_replace(' ', '_', $keyword));
        $first = today('UTC')->subDays(15)->format('Ymd').'00';
        $last = today('UTC')->subDay()->format('Ymd').'00';
        try {
            $response = Http::withUserAgent('NusaTrendAI/1.0 (https://github.com/aldifnbb/nusatrend-ai)')
                ->connectTimeout(5)->timeout(10)
                ->get("https://wikimedia.org/api/rest_v1/metrics/pageviews/per-article/id.wikipedia.org/all-access/user/$article/daily/$first/$last");
        } catch (ConnectionException) {
            return [];
        }
        if (! $response->ok() || ! is_array($items = $response->json('items'))) {
            return [];
        }
        $rows = [];
        foreach ($items as $item) {
            $stamp = $item['timestamp'] ?? '';
            $views = $item['views'] ?? null;
            if (! is_int($views) || $views < 0 || ! is_string($stamp) || ! preg_match('/^\d{10}$/', $stamp) || $stamp < $first || $stamp > $last) {
                continue;
            }
            $day = Carbon::createFromFormat('!YmdH', $stamp, 'UTC');
            if ($day->format('YmdH') !== $stamp) {
                continue;
            }
            $rows[$stamp] = [
                'keyword' => $keyword, 'region' => 'Wikipedia Indonesia', 'category' => $category, 'source' => 'Wikimedia',
                'volume' => $views, 'insight_date' => $day->toDateString(), 'popularity_score' => min(100, round(30 * log10(1 + $views))),
            ];
        }

        return array_values($rows);
    }

    private function demo(): array
    {
        $rows = [];
        $provinces = BusinessProfile::distinct()->pluck('province')->all();
        $regions = array_unique(['Indonesia', 'Sumatera Utara', 'DKI Jakarta', 'Jawa Barat', ...array_intersect($provinces, array_keys(config('nusatrend.regions')))]);
        foreach ($regions as $region) {
            foreach (config('nusatrend.topics') as $category => $topics) {
                foreach (array_slice($topics, 0, 5) as $i => $keyword) {
                    foreach (range(0, 13) as $offset) {
                        $day = today()->subDays($offset);
                        $score = 67 - 3 * $i + crc32($region.$keyword) % 21 + round(8 * sin($day->timestamp / 172800 + $i)) + crc32($keyword.$day->toDateString()) % 6;
                        $rows[] = ['keyword' => $keyword, 'category' => $category, 'region' => $region, 'source' => 'Simulasi', 'volume' => null,
                            'popularity_score' => min(99, $score), 'insight_date' => $day->toDateString()];
                    }
                }
            }
        }

        return $rows;
    }
}
