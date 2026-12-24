<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Repositories\InsightRepository;
use App\Services\OpportunityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    public function __construct(private InsightRepository $repository) {}

    public function index(Request $request): JsonResponse
    {
        return ApiResponse::success('Daftar peluang.', $this->repository->opportunities($request->user())->simplePaginate(20));
    }

    public function show(Request $request, int $id): JsonResponse
    {
        return ApiResponse::success('Detail peluang.', $this->repository->opportunities($request->user())->findOrFail($id));
    }

    public function generate(Request $request, OpportunityService $service): JsonResponse
    {
        $data = $request->validate(['business_id' => 'required|integer|min:1', 'insight_id' => 'sometimes|integer|min:1']);

        return ApiResponse::success('Analisis tersimpan.', $service->generate($request->user(), $data), 201);
    }
}
