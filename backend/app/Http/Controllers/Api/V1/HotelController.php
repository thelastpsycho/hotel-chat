<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hotel\CreateHotelRequest;
use App\Http\Requests\Hotel\UpdateHotelRequest;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    /**
     * GET /api/v1/hotels
     * List all hotels (admin only in future, all for now)
     */
    public function index(Request $request)
    {
        $hotels = Hotel::withCount('rooms', 'users')->get();

        return response()->json([
            'data' => $hotels,
            'meta' => [
                'count' => $hotels->count(),
            ],
        ], 200); // API-03: Use proper HTTP status codes
    }

    /**
     * POST /api/v1/hotels
     * Create new hotel (per HOTEL-02)
     */
    public function store(CreateHotelRequest $request)
    {
        $hotel = Hotel::create($request->validated());

        return response()->json([
            'data' => $hotel,
            'message' => 'Hotel created successfully',
        ], 201); // 201 Created
    }

    /**
     * GET /api/v1/hotels/{id}
     * Get hotel details
     */
    public function show(Request $request, string $id)
    {
        $hotel = Hotel::with(['rooms', 'users'])->findOrFail($id);

        // Enforce hotel access (AUTH-05)
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotel->id !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        return response()->json([
            'data' => $hotel,
        ], 200);
    }

    /**
     * PUT/PATCH /api/v1/hotels/{id}
     * Update hotel details
     */
    public function update(UpdateHotelRequest $request, string $id)
    {
        $hotel = Hotel::findOrFail($id);

        // Enforce hotel access (AUTH-05)
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotel->id !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot modify other hotels',
            ], 403);
        }

        $hotel->update($request->validated());

        return response()->json([
            'data' => $hotel,
            'message' => 'Hotel updated successfully',
        ], 200);
    }

    /**
     * DELETE /api/v1/hotels/{id}
     * Delete hotel (cascade deletes rooms and users)
     */
    public function destroy(Request $request, string $id)
    {
        $hotel = Hotel::findOrFail($id);

        // Enforce hotel access (AUTH-05)
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotel->id !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot delete other hotels',
            ], 403);
        }

        $hotel->delete();

        return response()->json([
            'message' => 'Hotel deleted successfully',
        ], 200);
    }

    /**
     * GET /api/v1/hotels/{id}/rooms
     * Get rooms for a hotel
     */
    public function rooms(Request $request, string $id)
    {
        $hotel = Hotel::with('rooms')->findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotel->id !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        return response()->json([
            'data' => $hotel->rooms,
        ], 200);
    }

    /**
     * GET /api/v1/hotels/{id}/staff
     * Get staff for a hotel
     */
    public function staff(Request $request, string $id)
    {
        $hotel = Hotel::with('users')->findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotel->id !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        return response()->json([
            'data' => $hotel->users,
        ], 200);
    }
}
