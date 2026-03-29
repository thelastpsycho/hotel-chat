<?php

namespace App\Models;

use App\Traits\HasUuid;
use Database\Factories\RequestStatusHistoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['service_request_id', 'from_status', 'to_status', 'changed_by_staff_id', 'notes'])]
class RequestStatusHistory extends Model
{
    /** @use HasFactory<RequestStatusHistoryFactory> */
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
            'from_status' => 'string',
            'to_status' => 'string',
        ];
    }

    /**
     * Get the service request for the history entry.
     */
    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    /**
     * Get the staff member who made the change.
     */
    public function changedByStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_staff_id');
    }
}
