<?php

namespace App\Services\Location;

use App\Models\BusinessProfile;

class RegionDirectory
{
    private array $sheets = [];

    private function sheet(string $key): array
    {
        if ($key !== 'provinces' && ! isset($this->sheet('provinces')[$key])) {
            return [];
        }

        return $this->sheets[$key] ??= json_decode(file_get_contents(resource_path("reference/areas/$key.json")), true, 10, JSON_THROW_ON_ERROR);
    }

    public function children(string $parent = ''): array
    {
        $rows = $this->sheet($parent === '' ? 'provinces' : substr($parent, 0, 2));
        $result = [];
        foreach ($rows as $code => $row) {
            if ($parent === '' || (str_contains((string) $code, '.') && substr($code, 0, strrpos($code, '.')) === $parent)) {
                $result[] = ['code' => (string) $code, 'name' => $row[0]];
            }
        }
        usort($result, fn ($a, $b) => strcasecmp($a['name'], $b['name']));

        return $result;
    }

    public function address(string $code): ?array
    {
        if (! preg_match('/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/D', $code)) {
            return null;
        }
        $p = substr($code, 0, 2);
        $rows = $this->sheet($p);
        if (! isset($rows[$code])) {
            return null;
        }

        return ['province' => $this->sheet('provinces')[$p][0], 'city' => $rows[substr($code, 0, 5)][0],
            'district' => $rows[substr($code, 0, 8)][0], 'village' => $rows[$code][0], 'area_code' => $code];
    }

    // Read only outlines close to this search, keeping a local fallback beneath the web tiles.
    public function outlines(array $center, int $radius): array
    {
        $dir = resource_path('reference/areas');
        $index = json_decode(file_get_contents("$dir/bounds.json"), true, 4, JSON_THROW_ON_ERROR);
        $file = fopen("$dir/outlines.gz", 'rb');
        $result = [];
        $margin = 2 * $radius / 107;
        try {
            foreach ($index as [$south,$west,$north,$east,$start,$length]) {
                if ($north < $center['lat'] - $margin || $south > $center['lat'] + $margin ||
                   $east < $center['lng'] - $margin || $west > $center['lng'] + $margin) {
                    continue;
                }
                fseek($file, $start);
                [$code,$name,$lat,$lng,$rings] = json_decode(gzdecode(fread($file, $length)), true, 8, JSON_THROW_ON_ERROR);
                $result[] = compact('code', 'name', 'lat', 'lng', 'rings');
            }
        } finally {
            fclose($file);
        }

        return $result;
    }

    public function center(BusinessProfile $business): ?array
    {
        if ($business->area_code && $this->address($business->area_code)) {
            $row = $this->sheet(substr($business->area_code, 0, 2))[substr($business->area_code, 0, 8)];

            return ['label' => 'Kecamatan '.$row[0], 'lat' => $row[1], 'lng' => $row[2]];
        }
        foreach ($this->sheet('provinces') as $key => $province) {
            if (strcasecmp($province[0], $business->province) !== 0) {
                continue;
            }
            $matches = [];
            foreach ($this->sheet((string) $key) as $code => $row) {
                if (strlen($code) !== 5) {
                    continue;
                }
                if (strcasecmp($row[0], $business->city) === 0 || strcasecmp(preg_replace('/^(Kota|Kabupaten) /i', '', $row[0]), $business->city) === 0) {
                    $matches[] = ['label' => $row[0], 'lat' => $row[1], 'lng' => $row[2]];
                }
            }

            return count($matches) === 1 ? $matches[0] : null;
        }

        return null;
    }
}
