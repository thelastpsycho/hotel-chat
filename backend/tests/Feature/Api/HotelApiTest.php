<?php

namespace Tests\Feature\Api;

use App\Models\Hotel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HotelApiTest extends TestCase
{
    use RefreshDatabase;

    private Hotel $hotel;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        // Create authenticated user
        $auth = $this->createAuthUser();
        $this->token = $auth['token'];
        $this->hotel = $auth['hotel'];
    }

    public function test_get_hotels_returns_200_with_hotels_array()
    {
        $response = $this->withAuth($this->token)->getJson('/api/v1/hotels');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'meta' => ['count'],
            ])
            ->assertJsonCount(1, 'data');
    }

    public function test_post_hotels_creates_hotel_and_returns_201()
    {
        $data = [
            'name' => 'Test Hotel',
            'address' => '123 Test St',
            'phone' => '555-1234',
            'email' => 'test@example.com',
        ];

        $response = $this->withAuth($this->token)->postJson('/api/v1/hotels', $data);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data',
                'message',
            ])
            ->assertJsonPath('data.name', 'Test Hotel');

        $this->assertDatabaseHas('hotels', [
            'name' => 'Test Hotel',
            'email' => 'test@example.com',
        ]);
    }

    public function test_post_hotels_with_invalid_data_returns_422_with_validation_errors()
    {
        $data = [
            // Missing required 'name' field
            'email' => 'invalid-email',
        ];

        $response = $this->withAuth($this->token)->postJson('/api/v1/hotels', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email']);
    }

    public function test_get_hotel_by_id_returns_200_with_hotel_details()
    {
        $response = $this->withAuth($this->token)->getJson("/api/v1/hotels/{$this->hotel->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
            ])
            ->assertJsonPath('data.id', (string) $this->hotel->id)
            ->assertJsonPath('data.name', $this->hotel->name);
    }

    public function test_get_hotel_by_id_with_non_existent_id_returns_404()
    {
        $fakeId = '00000000-0000-0000-0000-000000000000';

        $response = $this->withAuth($this->token)->getJson("/api/v1/hotels/{$fakeId}");

        $response->assertStatus(404);
    }

    public function test_put_hotel_by_id_updates_hotel_and_returns_200()
    {
        $data = [
            'name' => 'Updated Hotel Name',
            'phone' => '555-9999',
        ];

        $response = $this->withAuth($this->token)->putJson("/api/v1/hotels/{$this->hotel->id}", $data);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Updated Hotel Name');

        $this->assertDatabaseHas('hotels', [
            'id' => $this->hotel->id,
            'name' => 'Updated Hotel Name',
            'phone' => '555-9999',
        ]);
    }

    public function test_delete_hotel_by_id_deletes_hotel_and_returns_200()
    {
        $response = $this->withAuth($this->token)->deleteJson("/api/v1/hotels/{$this->hotel->id}");

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Hotel deleted successfully');

        $this->assertDatabaseMissing('hotels', [
            'id' => $this->hotel->id,
        ]);
    }
}
