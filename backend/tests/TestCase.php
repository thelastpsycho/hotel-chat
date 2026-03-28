<?php

namespace Tests;

use App\Models\Department;
use App\Models\Hotel;
use App\Models\User;
use App\Services\Jwt\JwtService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Set JWT secret for all tests
        config(['jwt.secret' => 'test-secret-key-min-32-chars-long']);
        config(['jwt.algorithm' => 'HS256']);
    }

    /**
     * Create an authenticated staff user with JWT token
     */
    protected function createAuthUser($attributes = []): array
    {
        $hotel = Hotel::factory()->create();

        // Generate unique slug for department to avoid conflicts
        $uniqueSlug = 'dept-' . Str::random(8);
        $department = Department::create([
            'name' => 'Test Department',
            'slug' => $uniqueSlug,
            'description' => 'Test department',
        ]);

        $user = User::factory()->create(array_merge([
            'hotel_id' => $hotel->id,
            'role' => 'staff',
        ], $attributes));

        $user->departments()->attach([$department->id]);

        $jwtService = app(JwtService::class);
        $token = $jwtService->generateStaffToken($user);

        return [
            'user' => $user,
            'token' => $token,
            'hotel' => $hotel,
        ];
    }

    /**
     * Make an authenticated request with JWT token
     */
    protected function withAuth($token): self
    {
        return $this->withToken($token);
    }
}
