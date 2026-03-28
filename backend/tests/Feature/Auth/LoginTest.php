<?php

namespace Tests\Feature\Auth;

use App\Models\Department;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private Hotel $hotel;

    private User $user;

    private string $password = 'password123';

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

        // Create user with departments
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt($this->password),
            'hotel_id' => $this->hotel->id,
            'role' => 'staff',
        ]);
        $this->user->departments()->attach([$department->id]);
    }

    public function test_login_with_valid_credentials_returns_200(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $this->user->email,
            'password' => $this->password,
        ]);

        $response->assertStatus(200);
    }

    public function test_login_returns_jwt_cookie(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $this->user->email,
            'password' => $this->password,
        ]);

        $response->assertCookie('jwt_token');
    }

    public function test_login_returns_user_data(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $this->user->email,
            'password' => $this->password,
        ]);

        $response->assertJsonStructure([
            'user' => [
                'id',
                'name',
                'email',
                'role',
                'hotel_id',
                'department_access',
            ],
        ]);

        $response->assertJson([
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
                'role' => 'staff',
                'hotel_id' => $this->hotel->id,
            ],
        ]);
    }

    public function test_login_with_invalid_email_returns_401(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'wrong@example.com',
            'password' => $this->password,
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'error' => 'Invalid credentials',
        ]);
    }

    public function test_login_with_invalid_password_returns_401(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $this->user->email,
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'error' => 'Invalid credentials',
        ]);
    }

    public function test_auth_me_returns_user_info_for_authenticated_staff(): void
    {
        // First login to get token
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $this->user->email,
            'password' => $this->password,
        ]);

        // Extract token from cookie header
        $cookies = $loginResponse->headers->get('set-cookie');
        $this->assertNotNull($cookies);
        preg_match('/jwt_token=([^;]+)/', $cookies, $matches);
        $token = $matches[1];

        // Then call /auth/me with token in Authorization header
        $response = $this->withToken($token)
            ->getJson('/api/v1/auth/me');

        $response->assertStatus(200);
        $response->assertJson([
            'type' => 'staff',
            'user' => [
                'id' => $this->user->id,
                'email' => $this->user->email,
            ],
        ]);
    }

    public function test_auth_me_without_token_returns_401(): void
    {
        $response = $this->getJson('/api/v1/auth/me');

        $response->assertStatus(401);
    }

    public function test_logout_clears_jwt_cookie(): void
    {
        // First login to get token
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $this->user->email,
            'password' => $this->password,
        ]);

        // Extract token from cookie header
        $cookies = $loginResponse->headers->get('set-cookie');
        $this->assertNotNull($cookies);
        preg_match('/jwt_token=([^;]+)/', $cookies, $matches);
        $token = $matches[1];

        // Then logout with token in Authorization header
        $response = $this->withToken($token)
            ->postJson('/api/v1/auth/logout');

        $response->assertStatus(200);
        $response->assertCookie('jwt_token', null);
    }
}
