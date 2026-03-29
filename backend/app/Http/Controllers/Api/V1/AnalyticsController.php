<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Services\Analytics\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    private AnalyticsService $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * GET /api/v1/analytics/dashboard
     * Get analytics dashboard statistics
     */
    public function dashboard(Request $request): JsonResponse
    {
        $hotel = $request->user()->hotel;

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $stats = $this->analyticsService->getDashboardStats($hotel, $startDate, $endDate);

        return response()->json([
            'data' => $stats,
        ], 200);
    }

    /**
     * GET /api/v1/analytics/staff-performance
     * Get staff performance metrics (D-04: completion rate, first response time)
     */
    public function staffPerformance(Request $request): JsonResponse
    {
        $hotel = $request->user()->hotel;

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $performance = $this->analyticsService->getStaffPerformance($hotel, $startDate, $endDate);

        return response()->json([
            'data' => $performance,
        ], 200);
    }
}
