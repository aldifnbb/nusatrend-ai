<?php

namespace App\Services\Location;

use App\Models\BusinessProfile;

class PlaceDirectory
{
    private const ANCHORS = [
        'marketplace' => 'Pasar', 'mall' => 'Pusat belanja', 'supermarket' => 'Pasar swalayan', 'department_store' => 'Toserba',
        'bus_station' => 'Terminal bus', 'ferry_terminal' => 'Pelabuhan penyeberangan', 'university' => 'Universitas', 'college' => 'Perguruan tinggi',
        'attraction' => 'Objek wisata', 'food_court' => 'Pujasera',
    ];

    private function nearby(float $lat, float $lng, float $radius): \Generator
    {
        $dir = resource_path('reference/places');
        $index = json_decode(file_get_contents("$dir/index.json"), true, 4, JSON_THROW_ON_ERROR);
        $file = fopen("$dir/points.ndjson.gz", 'rb');
        try {
            // The extra 350 m covers the full survey area even at the search boundary.
            $edge = $radius + .35;
            for ($y = floor(($lat - $edge / 109) * 10); $y <= floor(($lat + $edge / 109) * 10); $y++) {
                for ($x = floor(($lng - $edge / 107) * 10); $x <= floor(($lng + $edge / 107) * 10); $x++) {
                    if (! isset($index["$y,$x"])) {
                        continue;
                    }
                    [$offset,$length] = $index["$y,$x"];
                    fseek($file, $offset);
                    foreach (explode("\n", trim(gzdecode(fread($file, $length)))) as $line) {
                        [$id,$a,$b,$tag,$name] = json_decode($line, true, 4, JSON_THROW_ON_ERROR);
                        $distance = self::distance($a, $b, $lat, $lng);
                        if ($distance <= $edge) {
                            yield ['id' => $id, 'lat' => $a, 'lng' => $b, 'tag' => $tag, 'name' => $name, 'meters' => (int) round($distance * 1000)];
                        }
                    }
                }
            }
        } finally {
            fclose($file);
        }
    }

    private static function distance(float $lat, float $lng, float $a, float $b): float
    {
        return 111.195 * hypot($a - $lat, ($b - $lng) * cos(deg2rad(($a + $lat) / 2)));
    }

    public function search(BusinessProfile $business, array $center, int $radius, string $scope): array
    {
        $catalog = config('industries')[$business->category] ?? [];
        $specific = $scope === 'sub' && isset($catalog[$business->sub_category]);
        $tags = explode(' ', $specific ? $catalog[$business->sub_category] : implode(' ', $catalog));
        $matches = $anchors = $all = [];
        foreach ($this->nearby($center['lat'], $center['lng'], $radius) as $point) {
            $all[] = $point;
            if ($point['meters'] > $radius * 1000) {
                continue;
            }
            if (in_array($point['tag'], $tags, true)) {
                $matches[] = $point;
            }
            if (isset(self::ANCHORS[$point['tag']])) {
                $anchors[] = $point + ['type' => self::ANCHORS[$point['tag']]];
            }
        }
        usort($matches, fn ($a, $b) => $a['meters'] <=> $b['meters']);
        foreach ($anchors as $i => $anchor) {
            $n = 0;
            foreach ($all as $p) {
                if ($p['id'] !== $anchor['id'] && self::distance($anchor['lat'], $anchor['lng'], $p['lat'], $p['lng']) <= .35) {
                    $n++;
                }
            }
            $anchors[$i]['nearby'] = $n;
        }
        usort($anchors, fn ($a, $b) => ($b['nearby'] <=> $a['nearby']) ?: ($a['meters'] <=> $b['meters']));
        $survey = [];
        foreach ($anchors as $anchor) {
            if ($anchor['nearby'] < 2) {
                break;
            }
            foreach ($survey as $prev) {
                if (self::distance($anchor['lat'], $anchor['lng'], $prev['lat'], $prev['lng']) <= .35) {
                    continue 2;
                }
            }
            $survey[] = $anchor;
            if (count($survey) === 4) {
                break;
            }
        }

        return ['center' => $center, 'scope' => $specific ? 'sub' : 'category', 'label' => $specific ? $business->sub_category : $business->category,
            'tags' => array_values(array_unique(array_filter($tags))), 'radius' => $radius, 'total' => count($matches),
            'places' => array_slice($matches,0,200), 'survey' => $survey, 'snapshot' => '2026-10-09'];
    }
}
