<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\Location\PlaceDirectory;
use App\Services\Location\RegionDirectory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LocationController extends Controller
{
    public function areas(RegionDirectory $directory, string $parent = ''): JsonResponse
    {
        return ApiResponse::success('Wilayah administratif.', $directory->children($parent));
    }

    public function map(Request $request, PlaceDirectory $places, RegionDirectory $regions): JsonResponse
    {
        $args = $request->validate(['radius' => 'sometimes|integer|in:1,2,3,5', 'scope' => 'sometimes|in:category,sub',
            'lat' => 'required_with:lng|numeric|between:-12,7', 'lng' => 'required_with:lat|numeric|between:94,142']);
        $profile = $request->user()->businessProfile;
        if (! $profile) {
            throw ValidationException::withMessages(['business' => 'Buat profil usaha terlebih dahulu.']);
        }
        $center = isset($args['lat']) ? ['label' => 'Titik pilihan', 'lat' => (float) $args['lat'], 'lng' => (float) $args['lng']] : $regions->center($profile);
        if (! $center) {
            return ApiResponse::success('Lengkapi wilayah.', ['center' => null]);
        }
        $radius = $args['radius'] ?? 3;

        return ApiResponse::success('Peta usaha.', $places->search($profile, $center, $radius, $args['scope'] ?? 'sub') + ['districts' => $regions->outlines($center, $radius)]);
    }
}
