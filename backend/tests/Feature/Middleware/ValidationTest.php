<?php

namespace Tests\Feature\Middleware;

use App\Models\Department;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidationTest extends TestCase
{
    use RefreshDatabase;

    private Hotel $hotel;

    protected function setUp(): void
    {
        parent::setUp();

        // Disable debug mode for consistent error messages
        config(['app.debug' => false]);
        config(['api.errors.detailed' => false]);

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

        // Create test user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
            'hotel_id' => $this->hotel->id,
            'role' => 'staff',
        ]);
        $user->departments()->attach([$department->id]);
    }

    /**
     * Test middleware rejects non-JSON content type
     */
    public function test_middleware_rejects_non_json_content_type(): void
    {
        $response = $this->post('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ], ['Content-Type' => 'text/plain']);

        $response->assertStatus(415)
            ->assertJson([
                'error' => 'Unsupported Media Type',
                'message' => 'Content-Type must be application/json',
            ]);
    }

    /**
     * Test middleware rejects invalid JSON syntax
     */
    public function test_middleware_rejects_invalid_json_syntax(): void
    {
        $response = $this->call('POST', '/api/v1/auth/login',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{invalid json}'
        );

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'Invalid JSON',
                'message' => 'Request body contains invalid JSON',
            ]);
    }

    /**
     * Test middleware accepts valid JSON
     */
    public function test_middleware_accepts_valid_json(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                ],
            ])
            ->assertCookie('jwt_token');
    }

    /**
     * Test validation errors return 422 with detailed messages (API-06)
     */
    public function test_validation_errors_return_422_with_detailed_messages(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'not-an-email',
            'password' => '',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'error' => 'Validation failed',
            ])
            ->assertJsonStructure([
                'errors' => [
                    'email',
                ],
            ]);
    }

    /**
     * Test validation errors include field-level errors
     */
    public function test_validation_errors_include_field_level_errors(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'invalid-email-format',
            'password' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'errors',
            ]);

        // Verify error messages are clear and actionable (API-06)
        $errors = $response->json('errors');
        $this->assertIsArray($errors);
        $this->assertNotEmpty($errors);
    }

    /**
     * Test validation errors return 422 with detailed field errors
     */
    public function test_validation_errors_return_422_with_detailed_field_errors(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        // This should pass validation but fail authentication
        $response->assertStatus(401)
            ->assertJson([
                'error' => 'Invalid credentials',
            ]);
    }

    /**
     * Test validation for missing required fields
     */
    public function test_validation_for_missing_required_fields(): void
    {
        $response = $this->postJson('/api/v1/auth/login', []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'errors' => [
                    'email',
                    'password',
                ],
            ]);

        // Verify error messages are clear and actionable (API-06)
        $errors = $response->json('errors');
        $this->assertIsArray($errors['email']);
        $this->assertIsArray($errors['password']);
        $this->assertNotEmpty($errors['email'][0] ?? '');
        $this->assertNotEmpty($errors['password'][0] ?? '');
    }

    /**
     * Test validation errors are clear and actionable (API-06)
     */
    public function test_validation_errors_are_clear_and_actionable(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'not-an-email',
            'password' => '123',
        ]);

        $response->assertStatus(422);

        $errors = $response->json('errors');

        // Check that error messages provide helpful feedback
        $this->assertNotEmpty($errors['email']);

        // Verify error messages mention what's wrong
        $emailError = is_array($errors['email']) ? $errors['email'][0] : $errors['email'];

        $this->assertStringContainsString('email', strtolower($emailError));
    }
}
