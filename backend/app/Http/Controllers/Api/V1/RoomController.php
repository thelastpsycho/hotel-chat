<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Room\CreateRoomRequest;
use App\Http\Requests\Room\UpdateRoomRequest;
use App\Models\Room;
use App\Services\QrCode\QrCodeService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    private QrCodeService $qrCodeService;

    public function __construct(QrCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * GET /api/v1/hotels/{hotelId}/rooms
     * List rooms for a hotel (scoped to user's hotel per AUTH-05)
     */
    public function index(Request $request, string $hotelId)
    {
        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotelId !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        $rooms = Room::where('hotel_id', $hotelId)
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get();

        return response()->json([
            'data' => $rooms,
            'meta' => [
                'count' => $rooms->count(),
                'hotel_id' => $hotelId,
            ],
        ], 200);
    }

    /**
     * POST /api/v1/hotels/{hotelId}/rooms
     * Create room and generate QR code (per ROOM-01, ROOM-02, ROOM-03)
     */
    public function store(CreateRoomRequest $request, string $hotelId)
    {
        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotelId !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot create rooms for other hotels',
            ], 403);
        }

        $data = $request->validated();
        $data['hotel_id'] = $hotelId;
        $data['is_active'] = $data['is_active'] ?? true;

        $room = Room::create($data);

        // Generate QR code for the room (ROOM-02, ROOM-03)
        $qrCodeUrl = $this->qrCodeService->generateForRoom($room);

        $room->refresh();

        return response()->json([
            'data' => $room,
            'qr_code_url' => $qrCodeUrl,
            'message' => 'Room created with QR code',
        ], 201);
    }

    /**
     * GET /api/v1/rooms/{id}
     * Get room details
     */
    public function show(Request $request, string $id)
    {
        $room = Room::with('hotel')->findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && (string) $room->hotel_id !== (string) $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        return response()->json([
            'data' => $room,
        ], 200);
    }

    /**
     * PUT/PATCH /api/v1/rooms/{id}
     * Update room details (including is_active for ROOM-04)
     */
    public function update(UpdateRoomRequest $request, string $id)
    {
        $room = Room::findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && (string) $room->hotel_id !== (string) $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot modify other hotels',
            ], 403);
        }

        $room->update($request->validated());

        return response()->json([
            'data' => $room,
            'message' => 'Room updated successfully',
        ], 200);
    }

    /**
     * DELETE /api/v1/rooms/{id}
     * Delete room
     */
    public function destroy(Request $request, string $id)
    {
        $room = Room::findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && (string) $room->hotel_id !== (string) $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot delete other hotels',
            ], 403);
        }

        $room->delete();

        return response()->json([
            'message' => 'Room deleted successfully',
        ], 200);
    }

    /**
     * GET /api/v1/rooms/{id}/qr-code
     * Download QR code image (ROOM-03: printable QR codes)
     */
    public function downloadQrCode(Request $request, string $id)
    {
        $room = Room::findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && (string) $room->hotel_id !== (string) $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        try {
            return $this->qrCodeService->downloadQrCode($room);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'QR code not found. Please regenerate.',
            ], 404);
        }
    }

    /**
     * POST /api/v1/rooms/{id}/qr-code/regenerate
     * Regenerate QR code for a room
     */
    public function regenerateQrCode(Request $request, string $id)
    {
        $room = Room::findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && (string) $room->hotel_id !== (string) $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot modify other hotels',
            ], 403);
        }

        $qrCodeUrl = $this->qrCodeService->regenerateForRoom($room);

        return response()->json([
            'data' => $room->fresh(),
            'qr_code_url' => $qrCodeUrl,
            'message' => 'QR code regenerated successfully',
        ], 200);
    }
}
