<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Chat\SendMessageRequest;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Room;
use App\Services\AI\AIService;
use App\Services\Chat\ConversationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatController extends Controller
{
    private ConversationService $conversationService;
    private AIService $aiService;

    public function __construct(ConversationService $conversationService, AIService $aiService)
    {
        $this->conversationService = $conversationService;
        $this->aiService = $aiService;
    }

    /**
     * GET /api/v1/chat/room/{qrCode}
     * Get or create conversation for guest by room QR code
     */
    public function getConversation(Request $request, string $qrCode): JsonResponse
    {
        $room = Room::where('qr_code', $qrCode)->where('is_active', true)->first();

        if (!$room) {
            return response()->json([
                'error' => 'Invalid or inactive room QR code',
            ], 404);
        }

        $guestDeviceId = $request->header('X-Guest-Device-ID') ?? $request->ip();
        $conversation = $this->conversationService->getOrCreateConversation($room, $guestDeviceId);

        $messages = $conversation->messages()->get();

        return response()->json([
            'data' => [
                'conversation' => $conversation,
                'room' => $room->load('hotel'),
                'messages' => $messages,
            ],
        ], 200);
    }

    /**
     * POST /api/v1/chat/messages
     * Send a message (guest or staff)
     */
    public function sendMessage(SendMessageRequest $request): JsonResponse
    {
        $data = $request->validated();

        $conversation = Conversation::findOrFail($data['conversation_id']);

        // Create guest message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'room_id' => $conversation->room_id,
            'hotel_id' => $conversation->hotel_id,
            'sender_type' => $data['sender_type'] ?? 'guest',
            'sender_id' => $data['sender_id'] ?? null,
            'content' => $data['content'],
            'is_ai_generated' => false,
        ]);

        // Load sender with departments if staff message
        if ($message->isFromStaff()) {
            $message->load('sender.departments');
        }

        // Broadcast message event
        broadcast(new MessageSent($message));

        $conversation->incrementMessageCount();

        // Get AI response for guest messages
        $aiResponse = null;
        if ($message->isFromGuest()) {
            $aiResult = $this->aiService->generateResponse($conversation, $message);

            if ($aiResult['should_respond']) {
                $aiMessage = Message::create([
                    'conversation_id' => $conversation->id,
                    'room_id' => $conversation->room_id,
                    'hotel_id' => $conversation->hotel_id,
                    'sender_type' => 'ai',
                    'content' => $aiResult['response'],
                    'is_ai_generated' => true,
                    'ai_confidence' => $aiResult['confidence'],
                ]);

                // Broadcast AI message
                broadcast(new MessageSent($aiMessage));

                $conversation->incrementMessageCount();

                $aiResponse = [
                    'message' => $aiMessage,
                    'confidence' => $aiResult['confidence'],
                    'escalated' => $aiResult['escalated'],
                ];
            }
        }

        return response()->json([
            'data' => [
                'message' => $message,
                'ai_response' => $aiResponse,
            ],
        ], 201);
    }

    /**
     * GET /api/v1/chat/conversations/{id}/messages
     * Get message history for a conversation
     */
    public function getMessages(Request $request, string $id): JsonResponse
    {
        $conversation = Conversation::with(['room', 'hotel'])->findOrFail($id);

        $messages = $conversation->messages()
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'data' => [
                'conversation' => $conversation,
                'messages' => $messages,
            ],
        ], 200);
    }

    /**
     * GET /api/v1/chat/rooms/{roomId}/active-conversation
     * Get active conversation for a room (staff view)
     */
    public function getActiveConversation(Request $request, string $roomId): JsonResponse
    {
        $room = Room::findOrFail($roomId);

        $conversation = $room->activeConversation();

        if (!$conversation) {
            return response()->json([
                'data' => null,
                'message' => 'No active conversation for this room',
            ], 200);
        }

        $messages = $conversation->messages()->orderBy('created_at', 'asc')->get();

        return response()->json([
            'data' => [
                'conversation' => $conversation,
                'room' => $room,
                'messages' => $messages,
            ],
        ], 200);
    }
}
