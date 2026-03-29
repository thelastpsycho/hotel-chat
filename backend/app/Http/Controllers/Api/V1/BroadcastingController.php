<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

class BroadcastingController extends Controller
{
    /**
     * POST /api/v1/broadcasting/auth
     * Authenticate user for private channel access
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'channel_name' => 'required|string',
            'socket_id' => 'required|string',
        ]);

        $channelName = $request->input('channel_name');

        // Extract channel parameters
        // Format: private-hotel.{hotelId}.requests or private-department.{deptId}.requests
        $pattern = '/private-([^.]+)\.([^>.]+)/';

        if (preg_match($pattern, $channelName, $matches)) {
            $channelType = $matches[1];
            $channelId = $matches[2];

            // Authorization is handled by routes/channels.php
            // We just need to pass the request to Broadcast::auth
            return Broadcast::auth($request);
        }

        return response()->json([
            'error' => 'Invalid channel format',
        ], 400);
    }
}
