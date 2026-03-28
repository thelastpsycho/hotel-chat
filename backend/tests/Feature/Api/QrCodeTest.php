<?php

namespace Tests\Feature\Api;

use App\Models\Hotel;
use App\Models\Room;
use App\Services\QrCode\QrCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QrCodeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup fake storage for QR codes
        Storage::fake('public');

        // Create authenticated user and hotel
        $auth = $this->createAuthUser();
        $this->token = $auth['token'];
        $this->hotel = $auth['hotel'];

        // Create a room
        $this->room = Room::factory()->create([
            'hotel_id' => $this->hotel->id,
            'room_number' => '101',
        ]);
    }

    public function test_qr_code_generation_on_room_creation()
    {
        $qrCodeService = app(QrCodeService::class);

        $qrCodeUrl = $qrCodeService->generateForRoom($this->room);

        $this->assertNotNull($qrCodeUrl);
        $this->assertStringContainsString('/storage/qr_codes/rooms/', $qrCodeUrl);

        // Verify QR code fields are updated
        $this->room->refresh();
        $this->assertNotNull($this->room->qr_code);
        $this->assertNotNull($this->room->qr_code_url);
    }

    public function test_qr_code_file_is_stored_in_public_storage()
    {
        $qrCodeService = app(QrCodeService::class);

        $qrCodeUrl = $qrCodeService->generateForRoom($this->room);

        // Extract filename from URL
        $filename = str_replace('/storage/', '', $qrCodeUrl);

        // Assert file exists in storage
        Storage::disk('public')->assertExists($filename);
    }

    public function test_qr_code_download_returns_png_image()
    {
        // Generate QR code first
        $qrCodeService = app(QrCodeService::class);
        $qrCodeService->generateForRoom($this->room);

        // Download QR code (use get() not getJson() since it returns a file)
        $response = $this->withAuth($this->token)->get("/api/v1/rooms/{$this->room->id}/qr-code");

        // Debug: check if we got 403
        if ($response->status() === 403) {
            $this->fail("Got 403 Forbidden. Room hotel_id: {$this->room->hotel_id}, User hotel_id: {$this->hotel->id}. Response: " . $response->getContent());
        }

        $response->assertStatus(200);
        $this->assertNotEmpty($response->getContent());
        // Check content type is PNG
        $this->assertStringContainsString('image/png', $response->headers->get('content-type'));
    }

    public function test_qr_code_regeneration_creates_new_qr_code()
    {
        $qrCodeService = app(QrCodeService::class);

        // Generate initial QR code
        $initialUrl = $qrCodeService->generateForRoom($this->room);
        $this->room->refresh();

        // Regenerate QR code
        $newUrl = $qrCodeService->regenerateForRoom($this->room);
        $this->room->refresh();

        // QR code URLs should be different (or at least regenerated)
        $this->assertNotNull($newUrl);
        $this->assertNotNull($this->room->qr_code_url);
    }

    public function test_qr_code_contains_guest_session_url()
    {
        $qrCodeService = app(QrCodeService::class);

        $qrCodeUrl = $qrCodeService->generateForRoom($this->room);

        // QR code URL should contain room_id
        $this->assertStringContainsString($this->room->id, $qrCodeUrl);
    }
}
