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

class ServiceRequestAssigned implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public ServiceRequest $request,
        public ?string $previousStaffId,
        public string $newStaffId
    ) {}

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('hotel.' . $this->request->hotel_id . '.requests'),
            new PrivateChannel('request.' . $this->request->id),
            new PrivateChannel('staff.' . $this->newStaffId . '.assignments'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'ServiceRequestAssigned';
    }

    /**
     * Data to broadcast with the event.
     */
    public function broadcastWith(): array
    {
        return [
            'request_id' => $this->request->id,
            'previous_staff_id' => $this->previousStaffId,
            'new_staff_id' => $this->newStaffId,
            'assigned_staff' => $this->request->assignedStaff ? [
                'id' => $this->request->assignedStaff->id,
                'name' => $this->request->assignedStaff->name,
            ] : null,
            'updated_at' => $this->request->updated_at->toISOString(),
        ];
    }
}
