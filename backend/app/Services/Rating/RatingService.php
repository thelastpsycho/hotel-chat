<?php

namespace App\Services\Rating;

use App\Models\Rating;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class RatingService
{
    /**
     * Create a new rating for a completed request.
     * D-14: First rating is final (no changes allowed)
     */
    public function createRating(ServiceRequest $request, int $rating, ?string $comment = null): Rating
    {
        // Check if rating already exists (D-14: first rating is final)
        if ($request->rating) {
            return $request->rating;
        }

        return Rating::create([
            'service_request_id' => $request->id,
            'room_id' => $request->room_id,
            'hotel_id' => $request->hotel_id,
            'rating' => $rating,
            'comment' => $comment,
            'rated_at' => now(),
        ]);
    }

    /**
     * Schedule a rating prompt job with delay.
     * D-12: 5-10 minute delay after staff marks complete
     */
    public function scheduleRatingPrompt(ServiceRequest $request): void
    {
        // Dispatch job with 5 minute delay
        dispatch(function () use ($request) {
            $this->sendRatingPrompt($request);
        })->delay(now()->addMinutes(5));
    }

    /**
     * Send rating prompt to guest via WebSocket.
     * The frontend will display the rating UI.
     */
    private function sendRatingPrompt(ServiceRequest $request): void
    {
        // This will be handled by broadcasting an event
        // The frontend listens for this event and shows the rating component
        // Implementation depends on the WebSocket setup from Phase 4

        Log::info('Rating prompt scheduled', [
            'request_id' => $request->id,
            'room_id' => $request->room_id,
        ]);
    }

    /**
     * Check if a request can be rated.
     */
    public function canBeRated(ServiceRequest $request): bool
    {
        return $request->status === 'completed' && !$request->rating;
    }

    /**
     * Get rating prompt timing (D-12: 5-10 minute delay).
     */
    public function getRatingPromptDelay(): int
    {
        return 5; // 5 minutes delay
    }
}
