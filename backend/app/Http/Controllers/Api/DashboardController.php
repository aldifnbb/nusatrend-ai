<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Repositories\InsightRepository;
use App\Services\Trend\TrendService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private InsightRepository $repository, private TrendService $trends) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user()->load('businessProfile');

        return ApiResponse::success('Ringkasan usaha.', [
            'business' => $user->businessProfile, 'options' => $this->trends->options(),
            'latestOpportunity' => $this->repository->opportunities($user)->first(),
            'campaigns' => $this->repository->campaigns($user)->limit(3)->get(),
            'history' => $this->repository->history($user)->limit(5)->get(),
            'trends' => $this->trends->browse($user, limit: 5),
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        return ApiResponse::success('Riwayat aktivitas.', $this->repository->history($request->user())->simplePaginate(20));
    }
}
