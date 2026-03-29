<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public Message $message
    ) {}

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('conversation.' . $this->message->conversation_id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'MessageSent';
    }

    /**
     * Data to broadcast with the event.
     */
    public function broadcastWith(): array
    {
        $senderName = null;
        $senderDepts = [];
        if ($this->message->sender_type === 'staff' && $this->message->sender) {
            $senderName = $this->message->sender->name;
            $senderDepts = $this->message->sender->departments->pluck('id')->toArray();
        } elseif ($this->message->sender_type === 'ai') {
            $senderName = 'AI Assistant';
        }

        return [
            'message' => [
                'id' => $this->message->id,
                'conversation_id' => $this->message->conversation_id,
                'sender_type' => $this->message->sender_type,
                'sender_id' => $this->message->sender_id,
                'content' => $this->message->content,
                'is_ai_generated' => $this->message->is_ai_generated,
                'created_at' => $this->message->created_at->toISOString(),
                'sender' => $this->message->sender_type === 'staff' ? [
                    'id' => $this->message->sender->id,
                    'name' => $this->message->sender->name,
                    'department_access' => $senderDepts,
                ] : null,
            ],
            'sender_name' => $senderName,
        ];
    }
}
