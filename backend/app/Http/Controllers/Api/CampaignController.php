<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Repositories\InsightRepository;
use App\Services\Campaign\CampaignService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index(Request $request, InsightRepository $repository): JsonResponse
    {
        return ApiResponse::success('Kampanye tersimpan.', $repository->campaigns($request->user())->simplePaginate(20));
    }

    public function generate(Request $request, CampaignService $service): JsonResponse
    {
        $data = $request->validate(['opportunity_id' => 'required|integer|min:1']);

        return ApiResponse::success('Kampanye tersimpan.', $service->generate($request->user(), $data['opportunity_id']), 201);
    }
}
