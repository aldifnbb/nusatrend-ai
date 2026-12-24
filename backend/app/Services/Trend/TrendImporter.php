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
            MarketInsight::upsert($batch, [...MarketInsight::TOPIC, 'insight_date'], ['popularity_score', 'volume', 'reference_volume', 'sample_size', 'updated_at']);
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
        // Never label a national fallback feed as a province.
        $url = (string) $xml->channel->link;
        parse_str((string) parse_url($url, PHP_URL_QUERY), $fields);
        if (($fields['geo'] ?? 'ID') !== $code) {
            return [];
        }
        $rows = [];
        foreach ($xml->channel->item as $item) {
            $keyword = Str::squish(strip_tags((string) $item->title));
            $traffic = strtoupper(trim((string) $item->children('ht', true)->approx_traffic));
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
                'volume' => $volume, 'insight_date' => today()->toDateString(),
            ];
        }

        if (! $rows) {
            return [];
        }
        $peak = max(array_column($rows, 'volume'));

        return array_map(fn ($row) => $row + ['popularity_score' => (int) round(100 * $row['volume'] / $peak),
            'reference_volume' => $peak, 'sample_size' => count($rows)], array_values($rows));
    }

    private function wikipedia(string $category, string $keyword): array
    {
        $article = rawurlencode(str_replace(' ', '_', $keyword));
        $first = today('UTC')->subDays(55)->format('Ymd').'00';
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
            if (! is_int($views) || $views < 0 || $views > 1000000000 || ! is_string($stamp) || ! preg_match('/^\d{10}$/', $stamp) || $stamp < $first || $stamp > $last) {
                continue;
            }
            $day = Carbon::createFromFormat('!YmdH', $stamp, 'UTC');
            if ($day->format('YmdH') !== $stamp) {
                continue;
            }
            $rows[$stamp] = [
                'keyword' => $keyword, 'region' => 'Wikipedia Indonesia', 'category' => $category, 'source' => 'Wikimedia',
                'volume' => $views, 'insight_date' => $day->toDateString(),
            ];
        }

        ksort($rows);
        $result = [];
        $start = today('UTC')->subDays(28)->toDateString();
        foreach ($rows as $row) {
            $end = $row['insight_date'];
            if ($end < $start) {
                continue;
            }
            $from = Carbon::parse($end, 'UTC')->subDays(27)->toDateString();
            $window = array_filter($rows, fn ($d) => $d['insight_date'] >= $from && $d['insight_date'] <= $end);
            $peak = max(array_column($window, 'volume'));
            $result[] = $row + ['popularity_score' => $peak ? (int) round(100 * $row['volume'] / $peak) : 0,
                'reference_volume' => $peak, 'sample_size' => count($window)];
        }

        return $result;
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
                        $rows[] = ['keyword' => $keyword, 'category' => $category, 'region' => $region, 'source' => 'Simulasi', 'volume' => null, 'reference_volume' => null, 'sample_size' => null,
                            'popularity_score' => min(99, $score), 'insight_date' => $day->toDateString()];
                    }
                }
            }
        }

        return $rows;
    }
}
