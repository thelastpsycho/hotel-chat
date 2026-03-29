<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StaffDashboardController extends Controller
{
    /**
     * GET /api/v1/dashboard/hotels/{hotelId}/stats
     * Get dashboard statistics for a hotel
     */
    public function getStats(Request $request, string $hotelId): JsonResponse
    {
        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotelId !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        $query = ServiceRequest::where('hotel_id', $hotelId);

        // Filter by department if specified
        if ($request->has('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        $stats = [
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'urgent' => (clone $query)->where('is_urgent', true)
                ->whereIn('status', ['pending', 'in_progress'])
                ->count(),
            'unassigned' => (clone $query)->whereNull('assigned_staff_id')
                ->whereIn('status', ['pending', 'in_progress'])
                ->count(),
            'my_assigned' => (clone $query)->where('assigned_staff_id', $request->attributes->get('user_id'))
                ->whereIn('status', ['pending', 'in_progress'])
                ->count(),
        ];

        return response()->json([
            'data' => $stats,
        ], 200);
    }

    /**
     * GET /api/v1/dashboard/hotels/{hotelId}/staff
     * Get list of available staff for assignment
     */
    public function getStaff(Request $request, string $hotelId): JsonResponse
    {
        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotelId !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        $staff = User::where('hotel_id', $hotelId)
            ->where('role', 'staff')
            ->orderBy('name')
            ->get(['id', 'name', 'department_access']);

        return response()->json([
            'data' => $staff,
        ], 200);
    }

    /**
     * GET /api/v1/dashboard/hotels/{hotelId}/departments
     * Get list of departments for filtering
     */
    public function getDepartments(Request $request, string $hotelId): JsonResponse
    {
        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotelId !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        $departments = Department::where('hotel_id', $hotelId)
            ->orderBy('name')
            ->get(['id', 'name', 'color']);

        return response()->json([
            'data' => $departments,
        ], 200);
    }
}
