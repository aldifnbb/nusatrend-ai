<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\MarketInsight;
use App\Services\Trend\TrendService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrendController extends Controller
{
    public function __construct(private TrendService $trends) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['source' => 'nullable|in:Google Trends,Wikimedia,Simulasi', 'category' => 'nullable|string|max:100', 'region' => 'nullable|string|max:100', 'followed' => 'boolean']);

        return ApiResponse::success('Tren pasar.', $this->trends->browse($request->user(), $filters));
    }

    public function show(int $id): JsonResponse
    {
        $item = MarketInsight::currentMode()->findOrFail($id);

        if ($item->source === 'Google Trends') {
            $region = config('nusatrend.regions')[$item->region] ?? null;
            $item->geo = $region ? 'ID-'.$region : 'ID';
        }

        return ApiResponse::success('Riwayat tren.', ['trend' => $item, 'series' => $this->trends->series($item)]);
    }

    public function follow(Request $request, int $id): JsonResponse
    {
        $follow = $request->isMethod('put');
        $this->trends->follow($request->user(), MarketInsight::currentMode()->findOrFail($id), $follow);

        return ApiResponse::success($follow ? 'Tren diikuti.' : 'Berhenti mengikuti.', ['followed' => $follow]);
    }
}
