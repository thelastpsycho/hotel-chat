<?php

namespace App\Models;

use App\Traits\HasUuid;
use Database\Factories\ServiceRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['conversation_id', 'room_id', 'hotel_id', 'department_id', 'message_id', 'status', 'is_urgent', 'description', 'guest_details', 'ai_confidence', 'assigned_staff_id', 'completed_at', 'first_staff_response_at', 'acknowledged_at'])]
class ServiceRequest extends Model
{
    /** @use HasFactory<ServiceRequestFactory> */
    use HasFactory, HasUuid;

    /**
     * The primary key type.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'string',
            'is_urgent' => 'boolean',
            'ai_confidence' => 'decimal:4',
            'completed_at' => 'datetime',
            'first_staff_response_at' => 'datetime',
            'acknowledged_at' => 'datetime',
        ];
    }

    /**
     * Get the conversation that owns the request.
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Get the room that owns the request.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Get the hotel that owns the request.
     */
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Get the department for the request.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the message that triggered the request.
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    /**
     * Get the staff assigned to the request.
     */
    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }

    /**
     * Get the status history for the request.
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(RequestStatusHistory::class, 'service_request_id')->orderBy('created_at', 'desc');
    }

    /**
     * Get the rating for the request.
     */
    public function rating()
    {
        return $this->hasOne(Rating::class);
    }

    /**
     * Update status with history tracking.
     */
    public function updateStatus(string $newStatus, ?string $staffId = null, ?string $notes = null): void
    {
        $oldStatus = $this->status;

        RequestStatusHistory::create([
            'service_request_id' => $this->id,
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'changed_by_staff_id' => $staffId,
            'notes' => $notes,
        ]);

        $updateData = ['status' => $newStatus];

        // Track first staff response time
        if ($oldStatus === 'pending' && $newStatus === 'in_progress' && !$this->first_staff_response_at) {
            $updateData['first_staff_response_at'] = now();
        }

        // Track acknowledgment time (when staff takes ownership)
        if ($newStatus === 'in_progress' && !$this->acknowledged_at) {
            $updateData['acknowledged_at'] = now();
        }

        // Set completion time
        if ($newStatus === 'completed') {
            $updateData['completed_at'] = now();
        }

        $this->update($updateData);
    }

    /**
     * Record first staff response (for message-based responses).
     */
    public function recordFirstStaffResponse(): void
    {
        if (!$this->first_staff_response_at) {
            $this->update(['first_staff_response_at' => now()]);
        }
    }

    /**
     * Record acknowledgment (when staff is assigned or self-assigns).
     */
    public function recordAcknowledgment(): void
    {
        if (!$this->acknowledged_at) {
            $this->update(['acknowledged_at' => now()]);
        }
    }

    /**
     * Check if request is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if request is in progress.
     */
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if request is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Get status label for display.
     */
    public function getStatusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            default => 'Unknown',
        };
    }

    /**
     * Reclassify to a different department.
     */
    public function reclassify(string $newDepartmentId, ?string $staffId = null): void
    {
        $oldDepartmentId = $this->department_id;

        $this->update([
            'department_id' => $newDepartmentId,
        ]);

        // Log reclassification
        RequestStatusHistory::create([
            'service_request_id' => $this->id,
            'from_status' => $this->status,
            'to_status' => $this->status,
            'changed_by_staff_id' => $staffId,
            'notes' => "Reclassified from department {$oldDepartmentId} to {$newDepartmentId}",
        ]);
    }
}
