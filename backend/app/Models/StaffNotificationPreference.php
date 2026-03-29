<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffNotificationPreference extends Model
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
     * The attributes that are mass assignable.
     *
     * @var array
     */
    #[Fillable(['user_id', 'browser_push_enabled', 'telegram_enabled', 'event_preferences'])]
    protected $fillable = [
        'user_id',
        'browser_push_enabled',
        'telegram_enabled',
        'event_preferences',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'browser_push_enabled' => 'boolean',
            'telegram_enabled' => 'boolean',
            'event_preferences' => 'array',
        ];
    }

    /**
     * Get the user that owns the notification preferences.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if a specific event type notification is enabled.
     */
    public function isEventEnabled(string $event): bool
    {
        $defaults = [
            'new_assignment' => true,
            'status_change' => true,
            'new_message' => false,
            'escalation' => true,
        ];

        return $this->event_preferences[$event] ?? $defaults[$event] ?? true;
    }

    /**
     * Get default event preferences.
     */
    public static function getDefaultEventPreferences(): array
    {
        return [
            'new_assignment' => true,
            'status_change' => true,
            'new_message' => false,
            'escalation' => true,
        ];
    }
}
