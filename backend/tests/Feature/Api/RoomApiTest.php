<?php

namespace Tests\Feature\Api;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoomApiTest extends TestCase
{
    use RefreshDatabase;

    private Hotel $hotel;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        // Create authenticated user and hotel
        $auth = $this->createAuthUser();
        $this->token = $auth['token'];
        $this->hotel = $auth['hotel'];

        // Setup fake storage for QR codes
        Storage::fake('public');
    }

    public function test_get_rooms_for_hotel_returns_200_with_rooms_array()
    {
        Room::factory()->create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '101',
        ]);

        $response = $this->withAuth($this->token)->getJson("/api/v1/hotels/{$this->hotel->id}/rooms");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'meta' => ['count', 'hotel_id'],
            ])
            ->assertJsonPath('meta.hotel_id', (string) $this->hotel->id)
            ->assertJsonCount(1, 'data');
    }

    public function test_post_rooms_creates_room_and_generates_qr_code()
    {
        $data = [
            'room_number' => '201',
            'floor' => 2,
            'is_active' => true,
        ];

        $response = $this->withAuth($this->token)->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $data);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data',
                'qr_code_url',
                'message',
            ])
            ->assertJsonPath('data.room_number', '201')
            ->assertJsonPath('message', 'Room created with QR code');

        $this->assertDatabaseHas('rooms', [
            'hotel_id' => $this->hotel->id,
            'room_number' => '201',
            'floor' => 2,
        ]);

        // Check QR code was generated
        $room = Room::where('room_number', '201')->first();
        $this->assertNotNull($room->qr_code);
        $this->assertNotNull($room->qr_code_url);
    }

    public function test_post_rooms_generates_unique_qr_code()
    {
        $qrCodeService = app(\App\Services\QrCode\QrCodeService::class);

        $room1 = Room::factory()->create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '101',
        ]);

        $room2 = Room::factory()->create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '102',
        ]);

        // Generate QR codes for both rooms
        $qrCodeService->generateForRoom($room1);
        $qrCodeService->generateForRoom($room2);

        // QR codes should be unique
        $this->assertDatabaseHas('rooms', [
            'id' => $room1->id,
            'qr_code' => $room1->id,
        ]);

        $this->assertDatabaseHas('rooms', [
            'id' => $room2->id,
            'qr_code' => $room2->id,
        ]);

        $this->assertNotEquals($room1->qr_code, $room2->qr_code);
    }

    public function test_room_creation_fails_with_duplicate_room_number_in_same_hotel()
    {
        Room::factory()->create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '101',
        ]);

        $data = [
            'room_number' => '101', // Duplicate
            'floor' => 2,
        ];

        $response = $this->withAuth($this->token)->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $data);

        // This should fail due to unique constraint
        $response->assertStatus(500);
    }

    public function test_put_room_by_id_updates_room_including_is_active()
    {
        $room = Room::factory()->create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '101',
            'is_active' => true,
        ]);

        $data = [
            'is_active' => false,
            'floor' => 3,
        ];

        $response = $this->withAuth($this->token)->putJson("/api/v1/rooms/{$room->id}", $data);

        $response->assertStatus(200)
            ->assertJsonPath('data.is_active', false)
            ->assertJsonPath('data.floor', 3);

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'is_active' => false,
            'floor' => 3,
        ]);
    }

    public function test_delete_room_by_id_deletes_room_and_returns_200()
    {
        $room = Room::factory()->create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '101',
        ]);

        $response = $this->withAuth($this->token)->deleteJson("/api/v1/rooms/{$room->id}");

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Room deleted successfully');

        $this->assertDatabaseMissing('rooms', [
            'id' => $room->id,
        ]);
    }
}
