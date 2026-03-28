<?php

namespace Tests\Feature\Auth;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestSessionTest extends TestCase
{
    use RefreshDatabase;

    private Hotel $hotel;

    private Room $room;

    protected function setUp(): void
    {
        parent::setUp();

        // Create hotel
        $this->hotel = Hotel::create([
            'name' => 'Test Hotel',
            'address' => '123 Test St',
            'city' => 'Test City',
            'country' => 'Test Country',
            'is_active' => true,
        ]);

        // Create active room
        $this->room = Room::create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '101',
            'floor' => 1,
            'is_active' => true,
        ]);
    }

    public function test_guest_session_with_valid_room_id_returns_200(): void
    {
        $response = $this->postJson('/api/v1/auth/guest-session', [
            'room_id' => $this->room->id,
        ]);

        $response->assertStatus(200);
    }

    public function test_guest_session_returns_jwt_cookie(): void
    {
        $response = $this->postJson('/api/v1/auth/guest-session', [
            'room_id' => $this->room->id,
        ]);

        $response->assertCookie('jwt_token');
    }

    public function test_guest_session_returns_room_and_hotel_data(): void
    {
        $response = $this->postJson('/api/v1/auth/guest-session', [
            'room_id' => $this->room->id,
        ]);

        $response->assertJsonStructure([
            'room' => [
                'id',
                'room_number',
                'hotel_id',
                'hotel_name',
            ],
        ]);

        $response->assertJson([
            'room' => [
                'id' => $this->room->id,
                'room_number' => '101',
                'hotel_id' => $this->hotel->id,
                'hotel_name' => $this->hotel->name,
            ],
        ]);
    }

    public function test_guest_session_with_inactive_room_returns_403(): void
    {
        // Create inactive room
        $inactiveRoom = Room::create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '102',
            'floor' => 1,
            'is_active' => false,
        ]);

        $response = $this->postJson('/api/v1/auth/guest-session', [
            'room_id' => $inactiveRoom->id,
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'error' => 'Room is not active',
        ]);
    }

    public function test_guest_session_with_invalid_room_id_returns_422(): void
    {
        $response = $this->postJson('/api/v1/auth/guest-session', [
            'room_id' => 'non-existent-uuid',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['room_id']);
    }

    public function test_guest_session_with_missing_room_id_returns_422(): void
    {
        $response = $this->postJson('/api/v1/auth/guest-session', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['room_id']);
    }

    public function test_auth_me_returns_room_info_for_authenticated_guest(): void
    {
        // First create guest session to get token
        $sessionResponse = $this->postJson('/api/v1/auth/guest-session', [
            'room_id' => $this->room->id,
        ]);

        // Extract token from cookie header
        $cookies = $sessionResponse->headers->get('set-cookie');
        $this->assertNotNull($cookies);
        preg_match('/jwt_token=([^;]+)/', $cookies, $matches);
        $token = $matches[1];

        // Then call /auth/me with token in Authorization header
        $response = $this->withToken($token)
            ->getJson('/api/v1/auth/me');

        $response->assertStatus(200);
        $response->assertJson([
            'type' => 'guest',
            'room' => [
                'id' => $this->room->id,
                'room_number' => '101',
            ],
        ]);
    }
}
