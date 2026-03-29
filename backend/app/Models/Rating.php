<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rating extends Model
{
    use HasUuid;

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
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    #[Fillable(['service_request_id', 'room_id', 'hotel_id', 'rating', 'comment', 'rated_at'])]
    protected $fillable = [
        'service_request_id',
        'room_id',
        'hotel_id',
        'rating',
        'comment',
        'rated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'rated_at' => 'datetime',
        ];
    }

    /**
     * Get the service request that was rated.
     */
    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    /**
     * Get the room for the rating.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Get the hotel for the rating.
     */
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Get the staff member who handled the request (via service request).
     */
    public function staff()
    {
        return $this->serviceRequest->assignedStaff ?? null;
    }

    /**
     * Get the department for the rating (via service request).
     */
    public function department()
    {
        return $this->serviceRequest->department ?? null;
    }
}
