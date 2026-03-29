<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\ServiceRequest;
use App\Models\Conversation;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user has permission to listen on the channel.
|
*/

// Hotel-wide request channel - only staff from this hotel can listen
Broadcast::channel('hotel.{hotelId}.requests', function ($user, $hotelId) {
    return $user->hotel_id === $hotelId;
});

// Department-specific request channel - only staff with access to this department
Broadcast::channel('department.{departmentId}.requests', function ($user, $departmentId) {
    return in_array($departmentId, $user->department_access ?? []);
});

// Specific request channel - staff from the hotel can listen
Broadcast::channel('request.{requestId}', function ($user, $requestId) {
    $request = ServiceRequest::find($requestId);
    if (!$request) {
        return false;
    }
    return $user->hotel_id === $request->hotel_id;
});

// Conversation channel - staff from the hotel or guest from that room
Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    $conversation = Conversation::find($conversationId);
    if (!$conversation) {
        return false;
    }

    // Staff member from this hotel
    if ($user->hotel_id === $conversation->hotel_id) {
        return true;
    }

    // Guest from this room (guest JWT has room_id in token)
    if (isset($user->room_id) && $user->room_id === $conversation->room_id) {
        return true;
    }

    return false;
});

// Staff assignment channel - only the assigned staff member
Broadcast::channel('staff.{staffId}.assignments', function ($user, $staffId) {
    return $user->id === $staffId;
});

// Hotel staff presence channel - all staff from this hotel
Broadcast::channel('hotel.{hotelId}.staff', function ($user, $hotelId) {
    return $user->hotel_id === $hotelId && $user->role !== 'guest';
});

// Hotel presence channel for online/offline tracking
Broadcast::channel('hotel.{hotelId}.presence', function ($user, $hotelId) {
    return $user->hotel_id === $hotelId && $user->role !== 'guest';
});
