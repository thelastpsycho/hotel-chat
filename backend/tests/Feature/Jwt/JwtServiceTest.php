<?php

namespace Tests\Feature\Jwt;

use App\Models\Department;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use App\Services\Jwt\JwtException;
use App\Services\Jwt\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JwtServiceTest extends TestCase
{
    use RefreshDatabase;

    private JwtService $jwtService;

    private Hotel $hotel;

    private User $user;

    private Room $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->jwtService = app(JwtService::class);

        // Create hotel
        $this->hotel = Hotel::create([
            'name' => 'Test Hotel',
            'address' => '123 Test St',
            'city' => 'Test City',
            'country' => 'Test Country',
            'is_active' => true,
        ]);

        // Create department
        $department = Department::create([
            'name' => 'Housekeeping',
            'slug' => 'housekeeping',
            'description' => 'Housekeeping department',
        ]);

        // Create user with departments
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'hotel_id' => $this->hotel->id,
            'role' => 'staff',
        ]);
        $this->user->departments()->attach([$department->id]);

        // Create room
        $this->room = Room::create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '101',
            'floor' => 1,
            'is_active' => true,
        ]);
    }

    public function test_generate_staff_token_returns_valid_jwt(): void
    {
        $token = $this->jwtService->generateStaffToken($this->user);

        $this->assertIsString($token);
        $this->assertNotEmpty($token);
    }

    public function test_staff_token_payload_contains_required_fields(): void
    {
        $token = $this->jwtService->generateStaffToken($this->user);
        $payload = $this->jwtService->validateToken($token);

        $this->assertArrayHasKey('user_id', $payload);
        $this->assertArrayHasKey('hotel_id', $payload);
        $this->assertArrayHasKey('role', $payload);
        $this->assertArrayHasKey('department_access', $payload);
        $this->assertArrayHasKey('exp', $payload);
        $this->assertArrayHasKey('type', $payload);
        $this->assertEquals('staff', $payload['type']);
        $this->assertEquals($this->user->id, $payload['user_id']);
        $this->assertEquals($this->hotel->id, $payload['hotel_id']);
        $this->assertEquals('staff', $payload['role']);
        $this->assertIsArray($payload['department_access']);
    }

    public function test_staff_token_expiry_is_7_days(): void
    {
        $token = $this->jwtService->generateStaffToken($this->user);
        $payload = $this->jwtService->validateToken($token);

        $expectedExpiry = now()->addMinutes(10080)->timestamp; // 7 days
        $this->assertEqualsWithDelta($expectedExpiry, $payload['exp'], 5); // 5 second tolerance
    }

    public function test_generate_guest_token_returns_valid_jwt(): void
    {
        $token = $this->jwtService->generateGuestToken($this->room);

        $this->assertIsString($token);
        $this->assertNotEmpty($token);
    }

    public function test_guest_token_payload_contains_required_fields(): void
    {
        $token = $this->jwtService->generateGuestToken($this->room);
        $payload = $this->jwtService->validateToken($token);

        $this->assertArrayHasKey('room_id', $payload);
        $this->assertArrayHasKey('hotel_id', $payload);
        $this->assertArrayHasKey('exp', $payload);
        $this->assertArrayHasKey('type', $payload);
        $this->assertEquals('guest', $payload['type']);
        $this->assertEquals($this->room->id, $payload['room_id']);
        $this->assertEquals($this->hotel->id, $payload['hotel_id']);
    }

    public function test_guest_token_expiry_is_24_hours(): void
    {
        $token = $this->jwtService->generateGuestToken($this->room);
        $payload = $this->jwtService->validateToken($token);

        $expectedExpiry = now()->addMinutes(1440)->timestamp; // 24 hours
        $this->assertEqualsWithDelta($expectedExpiry, $payload['exp'], 5); // 5 second tolerance
    }

    public function test_validate_token_decodes_valid_token(): void
    {
        $token = $this->jwtService->generateStaffToken($this->user);
        $payload = $this->jwtService->validateToken($token);

        $this->assertIsArray($payload);
        $this->assertEquals($this->user->id, $payload['user_id']);
    }

    public function test_validate_token_throws_exception_for_invalid_token(): void
    {
        $this->expectException(JwtException::class);
        $this->expectExceptionMessage('Invalid or expired token');
        $this->expectExceptionCode(401);

        $this->jwtService->validateToken('invalid.token.here');
    }

    public function test_should_renew_guest_token_returns_true_when_less_than_60_minutes(): void
    {
        // Create token that expires in 30 minutes
        $payload = [
            'type' => 'guest',
            'exp' => now()->addMinutes(30)->timestamp,
        ];

        $result = $this->jwtService->shouldRenewGuestToken($payload);
        $this->assertTrue($result);
    }

    public function test_should_renew_guest_token_returns_false_when_more_than_60_minutes(): void
    {
        // Create token that expires in 120 minutes
        $payload = [
            'type' => 'guest',
            'exp' => now()->addMinutes(120)->timestamp,
        ];

        $result = $this->jwtService->shouldRenewGuestToken($payload);
        $this->assertFalse($result);
    }

    public function test_should_renew_guest_token_returns_false_for_staff_token(): void
    {
        $payload = [
            'type' => 'staff',
            'exp' => now()->addMinutes(30)->timestamp,
        ];

        $result = $this->jwtService->shouldRenewGuestToken($payload);
        $this->assertFalse($result);
    }
}
