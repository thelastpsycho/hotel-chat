<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\ServiceRequestAssigned;
use App\Events\ServiceRequestCreated;
use App\Events\ServiceRequestStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Http\Requests\ServiceRequest\CreateServiceRequestRequest;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Requests\ServiceRequest\UpdateServiceRequestRequest;
use App\Models\ServiceRequest;
use App\Services\AI\AIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceRequestController extends Controller
{
    private AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * POST /api/v1/service-requests
     * Create a new service request from guest message
     */
    public function store(CreateServiceRequestRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Classify the request using AI
        $classification = $this->aiService->classifyRequest(
            $data['description'],
            $data['hotel_id']
        );

        return DB::transaction(function () use ($data, $classification) {
            $request = ServiceRequest::create([
                'conversation_id' => $data['conversation_id'],
                'room_id' => $data['room_id'],
                'hotel_id' => $data['hotel_id'],
                'department_id' => $classification['department_id'],
                'message_id' => $data['message_id'] ?? null,
                'status' => 'pending',
                'is_urgent' => $classification['is_urgent'],
                'description' => $data['description'],
                'guest_details' => $data['guest_details'] ?? null,
                'ai_confidence' => $classification['confidence'],
            ]);

            // Load relationships
            $request->load(['department', 'room', 'hotel']);

            // Broadcast the new request
            Broadcast::event(new ServiceRequestCreated($request));

            // Get follow-up question if applicable
            $followUpQuestion = $this->aiService->getFollowUpQuestion($classification['department_name']);

            return response()->json([
                'data' => [
                    'request' => $request,
                    'classification' => [
                        'department_name' => $classification['department_name'],
                        'confidence' => $classification['confidence'],
                        'reasoning' => $classification['reasoning'],
                        'is_urgent' => $classification['is_urgent'],
                    ],
                    'follow_up_question' => $followUpQuestion,
                ],
            ], 201);
        });
    }

    /**
     * GET /api/v1/service-requests/{id}
     * Get service request details
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $serviceRequest = ServiceRequest::with([
            'department',
            'room',
            'hotel',
            'conversation',
            'message',
            'assignedStaff',
            'statusHistory',
            'statusHistory.changedByStaff'
        ])->findOrFail($id);

        // Enforce hotel access for authenticated staff
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && (string) $serviceRequest->hotel_id !== (string) $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        return response()->json([
            'data' => $serviceRequest,
        ], 200);
    }

    /**
     * PATCH /api/v1/service-requests/{id}
     * Update service request (status, assignment, reclassification)
     */
    public function update(UpdateServiceRequestRequest $request, string $id): JsonResponse
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && (string) $serviceRequest->hotel_id !== (string) $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot modify other hotels',
            ], 403);
        }

        $data = $request->validated();
        $staffId = $request->attributes->get('user_id');

        return DB::transaction(function () use ($serviceRequest, $data, $staffId) {
            // Handle status changes with history tracking
            if (isset($data['status']) && $data['status'] !== $serviceRequest->status) {
                $oldStatus = $serviceRequest->status;
                $serviceRequest->updateStatus(
                    $data['status'],
                    $staffId,
                    $data['status_notes'] ?? null
                );
                // Broadcast status change
                Broadcast::event(new ServiceRequestStatusChanged($serviceRequest, $oldStatus, $data['status']));
            }

            // Handle department reclassification
            if (isset($data['department_id']) && $data['department_id'] !== $serviceRequest->department_id) {
                $serviceRequest->reclassify($data['department_id'], $staffId);
            }

            // Handle staff assignment
            if (isset($data['assigned_staff_id'])) {
                $previousStaffId = $serviceRequest->assigned_staff_id;
                if ($data['assigned_staff_id'] !== $previousStaffId) {
                    $serviceRequest->update(['assigned_staff_id' => $data['assigned_staff_id']]);
                    $serviceRequest->load('assignedStaff');
                    // Record acknowledgment when assigned to a staff member
                    if ($data['assigned_staff_id'] && !$serviceRequest->acknowledged_at) {
                        $serviceRequest->recordAcknowledgment();
                    }
                    // Broadcast assignment change
                    Broadcast::event(new ServiceRequestAssigned($serviceRequest, $previousStaffId, $data['assigned_staff_id']));
                }
            }

            // Handle other fields
            $updatable = ['is_urgent', 'description', 'guest_details'];
            foreach ($updatable as $field) {
                if (isset($data[$field])) {
                    $serviceRequest->update([$field => $data[$field]]);
                }
            }

            $serviceRequest->load(['department', 'assignedStaff', 'statusHistory']);

            return response()->json([
                'data' => $serviceRequest,
                'message' => 'Service request updated successfully',
            ], 200);
        });
    }

    /**
     * GET /api/v1/conversations/{conversationId}/service-requests
     * Get all service requests for a conversation
     */
    public function getByConversation(Request $request, string $conversationId): JsonResponse
    {
        $requests = ServiceRequest::with(['department', 'assignedStaff'])
            ->where('conversation_id', $conversationId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'data' => $requests,
        ], 200);
    }

    /**
     * GET /api/v1/hotels/{hotelId}/service-requests
     * Get service requests for a hotel (staff view)
     */
    public function getByHotel(Request $request, string $hotelId): JsonResponse
    {
        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && $hotelId !== $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        $query = ServiceRequest::with(['department', 'room', 'assignedStaff'])
            ->where('hotel_id', $hotelId)
            ->orderBy('created_at', 'desc');

        // Filter by department if specified
        if ($request->has('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        // Filter by status if specified
        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by urgency if specified
        if ($request->has('is_urgent')) {
            $query->where('is_urgent', $request->input('is_urgent'));
        }

        $requests = $query->get();

        return response()->json([
            'data' => $requests,
            'meta' => [
                'count' => $requests->count(),
                'filters' => [
                    'department_id' => $request->input('department_id'),
                    'status' => $request->input('status'),
                    'is_urgent' => $request->input('is_urgent'),
                ],
            ],
        ], 200);
    }

    /**
     * POST /api/v1/service-requests/{id}/self-assign
     * Self-assign a service request to the current staff member
     */
    public function selfAssign(Request $request, string $id): JsonResponse
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && (string) $serviceRequest->hotel_id !== (string) $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot modify other hotels',
            ], 403);
        }

        $staffId = $request->attributes->get('user_id');
        $previousStaffId = $serviceRequest->assigned_staff_id;

        return DB::transaction(function () use ($serviceRequest, $staffId, $previousStaffId) {
            $serviceRequest->update(['assigned_staff_id' => $staffId]);
            $serviceRequest->load('assignedStaff');

            // Record acknowledgment when staff self-assigns
            if (!$serviceRequest->acknowledged_at) {
                $serviceRequest->recordAcknowledgment();
            }

            // Broadcast assignment
            Broadcast::event(new ServiceRequestAssigned($serviceRequest, $previousStaffId, $staffId));

            return response()->json([
                'data' => $serviceRequest,
                'message' => 'Request assigned to you successfully',
            ], 200);
        });
    }

    /**
     * GET /api/v1/service-requests/{id}/timeline
     * Get status timeline for a request
     */
    public function getTimeline(Request $request, string $id): JsonResponse
    {
        $serviceRequest = ServiceRequest::with(['statusHistory', 'statusHistory.changedByStaff'])
            ->findOrFail($id);

        // Enforce hotel access
        $userHotelId = $request->attributes->get('hotel_id');
        if ($userHotelId && (string) $serviceRequest->hotel_id !== (string) $userHotelId) {
            return response()->json([
                'error' => 'Unauthorized: Cannot access other hotels',
            ], 403);
        }

        return response()->json([
            'data' => [
                'request' => $serviceRequest,
                'timeline' => $serviceRequest->statusHistory,
            ],
        ], 200);
    }

    /**
     * POST /api/v1/service-requests/{id}/rating
     * Create a rating for a completed request (RATE-01, D-14: first rating is final)
     */
    public function createRating(Request $request, string $id): JsonResponse
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        // Only guests can rate (via room-based session)
        $roomId = $request->attributes->get('room_id');
        if (!$roomId || (string) $serviceRequest->room_id !== (string) $roomId) {
            return response()->json([
                'error' => 'Unauthorized. Only guests can rate requests.',
            ], 403);
        }

        // Request must be completed
        if ($serviceRequest->status !== 'completed') {
            return response()->json([
                'error' => 'Request must be completed before rating.',
            ], 400);
        }

        // Check if rating already exists (D-14: first rating is final)
        if ($serviceRequest->rating) {
            return response()->json([
                'data' => $serviceRequest->rating,
                'message' => 'Rating already submitted',
            ], 200);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $rating = Rating::create([
            'service_request_id' => $serviceRequest->id,
            'room_id' => $serviceRequest->room_id,
            'hotel_id' => $serviceRequest->hotel_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'rated_at' => now(),
        ]);

        return response()->json([
            'data' => $rating,
            'message' => 'Thank you for your feedback!',
        ], 201);
    }

    /**
     * GET /api/v1/service-requests/{id}/rating
     * Get rating for a request
     */
    public function getRating(Request $request, string $id): JsonResponse
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        $rating = $serviceRequest->rating;

        if (!$rating) {
            return response()->json([
                'data' => null,
                'message' => 'No rating submitted yet',
            ], 200);
        }

        return response()->json([
            'data' => $rating,
        ], 200);
    }
}
