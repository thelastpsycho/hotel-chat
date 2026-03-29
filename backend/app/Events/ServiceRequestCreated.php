<?php

namespace App\Events;

use App\Models\ServiceRequest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ServiceRequestCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public ServiceRequest $request
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * Broadcast to the hotel's department channel so relevant staff see it.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('hotel.' . $this->request->hotel_id . '.requests'),
            new PrivateChannel('department.' . $this->request->department_id . '.requests'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'ServiceRequestCreated';
    }

    /**
     * Data to broadcast with the event.
     */
    public function broadcastWith(): array
    {
        return [
            'request' => [
                'id' => $this->request->id,
                'conversation_id' => $this->request->conversation_id,
                'room_id' => $this->request->room_id,
                'hotel_id' => $this->request->hotel_id,
                'department_id' => $this->request->department_id,
                'status' => $this->request->status,
                'is_urgent' => $this->request->is_urgent,
                'description' => $this->request->description,
                'assigned_staff_id' => $this->request->assigned_staff_id,
                'created_at' => $this->request->created_at->toISOString(),
            ],
            'department' => [
                'id' => $this->request->department->id,
                'name' => $this->request->department->name,
                'slug' => $this->request->department->slug,
            ],
            'room' => [
                'id' => $this->request->room->id,
                'room_number' => $this->request->room->room_number,
            ],
        ];
    }
}
