<?php

namespace Tests\Feature\Middleware;

use App\Models\Department;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use App\Services\Jwt\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    private Hotel $hotel;

    private Room $room;

    private User $user;

    private User $user2;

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

        // Create department
        $department = Department::create([
            'name' => 'Housekeeping',
            'slug' => 'housekeeping',
            'description' => 'Housekeeping department',
        ]);

        // Create test users
        $this->user = User::create([
            'name' => 'Test User 1',
            'email' => 'test1@example.com',
            'password' => bcrypt('password123'),
            'hotel_id' => $this->hotel->id,
            'role' => 'staff',
        ]);
        $this->user->departments()->attach([$department->id]);

        $this->user2 = User::create([
            'name' => 'Test User 2',
            'email' => 'test2@example.com',
            'password' => bcrypt('password123'),
            'hotel_id' => $this->hotel->id,
            'role' => 'staff',
        ]);
        $this->user2->departments()->attach([$department->id]);

        // Create test room
        $this->room = Room::create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '101',
            'floor' => 1,
            'is_active' => true,
        ]);
    }

    /**
     * Test rate limiting allows requests within limit (API-05)
     */
    public function test_rate_limiting_allows_requests_within_limit(): void
    {
        // Generate JWT token directly
        $jwtService = app(JwtService::class);
        $token = $jwtService->generateStaffToken($this->user);

        // Make 5 requests (within limit)
        for ($i = 0; $i < 5; $i++) {
            $response = $this->withToken($token)->getJson('/api/v1/hotels');
            $response->assertStatus(200);
        }
    }

    /**
     * Test rate limiting blocks requests exceeding limit (API-05)
     */
    public function test_rate_limiting_blocks_requests_exceeding_limit(): void
    {
        // Generate JWT token directly
        $jwtService = app(JwtService::class);
        $token = $jwtService->generateStaffToken($this->user);

        // Make 6 requests (exceeds 5/min limit for auth endpoints)
        for ($i = 0; $i < 5; $i++) {
            $response = $this->withToken($token)->getJson('/api/v1/hotels');
            $response->assertStatus(200);
        }

        // 6th request should be rate limited
        $response = $this->withToken($token)->getJson('/api/v1/auth/me');
        $response->assertStatus(429)
            ->assertJson([
                'error' => 'Too many requests. Please try again later.',
            ])
            ->assertHeader('Retry-After');
    }

    /**
     * Test rate limit response includes X-RateLimit headers
     */
    public function test_rate_limit_includes_x_ratelimit_headers(): void
    {
        // Generate JWT token directly
        $jwtService = app(JwtService::class);
        $token = $jwtService->generateStaffToken($this->user);

        // Make a request and check for rate limit headers
        $response = $this->withToken($token)->getJson('/api/v1/auth/me');
        $response->assertStatus(200)
            ->assertHeader('X-RateLimit-Limit')
            ->assertHeader('X-RateLimit-Remaining');
    }

    /**
     * Test authenticated users get user-based limits
     */
    public function test_authenticated_users_get_user_based_limits(): void
    {
        // Generate JWT tokens directly
        $jwtService = app(JwtService::class);
        $token1 = $jwtService->generateStaffToken($this->user);
        $token2 = $jwtService->generateStaffToken($this->user2);

        // User1 makes 5 requests
        for ($i = 0; $i < 5; $i++) {
            $response = $this->withToken($token1)->getJson('/api/v1/auth/me');
            $response->assertStatus(200);
        }

        // User1 should be rate limited
        $response = $this->withToken($token1)->getJson('/api/v1/auth/me');
        $response->assertStatus(429);

        // User2 should still be able to make requests (separate limits)
        $response = $this->withToken($token2)->getJson('/api/v1/auth/me');
        $response->assertStatus(200);
    }

    /**
     * Test unauthenticated users get IP-based limits
     */
    public function test_unauthenticated_users_get_ip_based_limits(): void
    {
        // Make 10 guest session requests from same IP
        for ($i = 0; $i < 10; $i++) {
            $response = $this->postJson('/api/v1/auth/guest-session', [
                'room_id' => $this->room->id,
            ]);
            $response->assertStatus(200);
        }

        // 11th request should be rate limited (exceeds 10/min limit)
        $response = $this->postJson('/api/v1/auth/guest-session', [
            'room_id' => $this->room->id,
        ]);
        $response->assertStatus(429);
    }
}
