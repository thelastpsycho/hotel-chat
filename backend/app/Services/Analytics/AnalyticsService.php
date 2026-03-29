<?php

namespace App\Services\Analytics;

use App\Models\Department;
use App\Models\Hotel;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Get dashboard statistics for a hotel.
     * D-02: KPI cards (total requests, avg response time, completion rate, avg rating)
     * D-03: Default date range last 7 days
     */
    public function getDashboardStats(Hotel $hotel, ?string $startDate = null, ?string $endDate = null): array
    {
        $startDate = $startDate ?? now()->subDays(7)->startOfDay();
        $endDate = $endDate ?? now()->endOfDay();

        return [
            'total_requests' => $this->getTotalRequests($hotel, $startDate, $endDate),
            'avg_response_time' => $this->getAverageResponseTime($hotel, $startDate, $endDate),
            'completion_rate' => $this->getCompletionRate($hotel, $startDate, $endDate),
            'avg_rating' => $this->getAverageRating($hotel, $startDate, $endDate),
            'request_volume' => $this->getRequestVolume($hotel, $startDate, $endDate),
            'by_department' => $this->getByDepartment($hotel, $startDate, $endDate),
            'staff_performance' => $this->getStaffPerformance($hotel, $startDate, $endDate),
        ];
    }

    /**
     * Get total request count.
     */
    private function getTotalRequests(Hotel $hotel, $startDate, $endDate): int
    {
        return ServiceRequest::where('hotel_id', $hotel->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
    }

    /**
     * Get average response time.
     * D-01: Track three metrics separately - returning first staff response time
     */
    private function getAverageResponseTime(Hotel $hotel, $startDate, $endDate): array
    {
        $requests = ServiceRequest::where('hotel_id', $hotel->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('first_staff_response_at')
            ->get();

        if ($requests->isEmpty()) {
            return [
                'first_response' => 0,
                'acknowledged' => 0,
                'resolution' => 0,
            ];
        }

        $firstResponseTotal = 0;
        $acknowledgedTotal = 0;
        $resolutionTotal = 0;
        $firstResponseCount = 0;
        $acknowledgedCount = 0;
        $resolutionCount = 0;

        foreach ($requests as $request) {
            // First response time
            if ($request->first_staff_response_at) {
                $firstResponseTotal += $request->created_at->diffInSeconds($request->first_staff_response_at);
                $firstResponseCount++;
            }

            // Acknowledged time
            if ($request->acknowledged_at) {
                $acknowledgedTotal += $request->created_at->diffInSeconds($request->acknowledged_at);
                $acknowledgedCount++;
            }

            // Resolution time
            if ($request->completed_at) {
                $resolutionTotal += $request->created_at->diffInSeconds($request->completed_at);
                $resolutionCount++;
            }
        }

        return [
            'first_response' => $firstResponseCount > 0 ? round($firstResponseTotal / $firstResponseCount) : 0,
            'acknowledged' => $acknowledgedCount > 0 ? round($acknowledgedTotal / $acknowledgedCount) : 0,
            'resolution' => $resolutionCount > 0 ? round($resolutionTotal / $resolutionCount) : 0,
        ];
    }

    /**
     * Get completion rate (D-04: completion rate metric).
     */
    private function getCompletionRate(Hotel $hotel, $startDate, $endDate): float
    {
        $total = ServiceRequest::where('hotel_id', $hotel->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        if ($total === 0) {
            return 0.0;
        }

        $completed = ServiceRequest::where('hotel_id', $hotel->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->count();

        return round(($completed / $total) * 100, 2);
    }

    /**
     * Get average rating.
     */
    private function getAverageRating(Hotel $hotel, $startDate, $endDate): array
    {
        $ratings = DB::table('ratings')
            ->join('service_requests', 'ratings.service_request_id', '=', 'service_requests.id')
            ->where('service_requests.hotel_id', $hotel->id)
            ->whereBetween('ratings.rated_at', [$startDate, $endDate])
            ->select('ratings.rating')
            ->get();

        if ($ratings->isEmpty()) {
            return [
                'average' => 0,
                'count' => 0,
                'distribution' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
            ];
        }

        $average = $ratings->avg('rating');
        $count = $ratings->count();
        $distribution = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

        foreach ($ratings as $rating) {
            $distribution[$rating->rating]++;
        }

        return [
            'average' => round($average, 2),
            'count' => $count,
            'distribution' => $distribution,
        ];
    }

    /**
     * Get request volume over time (for line chart).
     */
    private function getRequestVolume(Hotel $hotel, $startDate, $endDate): array
    {
        return ServiceRequest::where('hotel_id', $hotel->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'count' => $item->count,
                ];
            })
            ->toArray();
    }

    /**
     * Get breakdown by department (for bar chart).
     */
    private function getByDepartment(Hotel $hotel, $startDate, $endDate): array
    {
        return Department::withCount(['serviceRequests' => function ($query) use ($hotel, $startDate, $endDate) {
            $query->where('hotel_id', $hotel->id)
                ->whereBetween('created_at', [$startDate, $endDate]);
        }])
            ->get()
            ->map(function ($department) {
                return [
                    'department' => $department->name,
                    'count' => $department->service_requests_count,
                ];
            })
            ->toArray();
    }

    /**
     * Get staff performance metrics (D-04: completion rate and first response time).
     */
    public function getStaffPerformance(Hotel $hotel, ?string $startDate = null, ?string $endDate = null): array
    {
        $startDate = $startDate ?? now()->subDays(7)->startOfDay();
        $endDate = $endDate ?? now()->endOfDay();

        $staff = User::where('hotel_id', $hotel->id)
            ->whereNotIn('role', ['admin'])
            ->get();

        $performance = [];

        foreach ($staff as $user) {
            $requests = ServiceRequest::where('hotel_id', $hotel->id)
                ->where('assigned_staff_id', $user->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();

            $totalAssigned = $requests->count();
            $completed = $requests->where('status', 'completed')->count();
            $completionRate = $totalAssigned > 0 ? round(($completed / $totalAssigned) * 100, 2) : 0;

            // First response time calculation
            $firstResponseRequests = $requests->whereNotNull('first_staff_response_at');
            if ($firstResponseRequests->isNotEmpty()) {
                $totalTime = 0;
                foreach ($firstResponseRequests as $request) {
                    $totalTime += $request->created_at->diffInSeconds($request->first_staff_response_at);
                }
                $avgFirstResponse = round($totalTime / $firstResponseRequests->count());
            } else {
                $avgFirstResponse = 0;
            }

            // Average rating
            $ratings = DB::table('ratings')
                ->join('service_requests', 'ratings.service_request_id', '=', 'service_requests.id')
                ->where('service_requests.assigned_staff_id', $user->id)
                ->whereBetween('ratings.rated_at', [$startDate, $endDate])
                ->avg('ratings.rating');

            $performance[] = [
                'staff_id' => $user->id,
                'name' => $user->name,
                'requests_handled' => $totalAssigned,
                'completion_rate' => $completionRate,
                'avg_first_response_time' => $avgFirstResponse,
                'avg_rating' => $avgRating ? round($avgRating, 2) : null,
            ];
        }

        // Sort by requests handled descending
        usort($performance, fn($a, $b) => $b['requests_handled'] <=> $a['requests_handled']);

        return $performance;
    }
}
