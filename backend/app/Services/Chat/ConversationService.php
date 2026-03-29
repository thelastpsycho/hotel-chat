<?php

namespace App\Services\Chat;

use App\Models\Conversation;
use App\Models\Room;

class ConversationService
{
    /**
     * Get or create conversation for a room and guest device
     */
    public function getOrCreateConversation(Room $room, string $guestDeviceId): Conversation
    {
        // Try to find recent conversation for this device
        $conversation = Conversation::where('room_id', $room->id)
            ->where('guest_device_id', $guestDeviceId)
            ->where('created_at', '>', now()->subHours(24))
            ->first();

        if ($conversation) {
            return $conversation;
        }

        // Create new conversation
        return Conversation::create([
            'room_id' => $room->id,
            'hotel_id' => $room->hotel_id,
            'guest_identifier' => 'Room ' . $room->room_number,
            'guest_device_id' => $guestDeviceId,
            'started_at' => now(),
        ]);
    }

    /**
     * Get greeting message for new conversation
     */
    public function getGreetingMessage(Room $room): string
    {
        return "Welcome to {$room->hotel->name}! I'm your virtual assistant. How can I help you today?";
    }
}
