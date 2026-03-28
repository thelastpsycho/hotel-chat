<?php

namespace App\Services\QrCode;

use App\Models\Room;
use Illuminate\Support\Facades\Storage;
use Endroid\QrCode\QrCode as EndroidQrCode;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeService
{
    private PngWriter $writer;

    public function __construct()
    {
        $this->writer = new PngWriter();
    }

    /**
     * Generate QR code for a room
     * Creates unique QR code containing room_id for guest access
     */
    public function generateForRoom(Room $room): string
    {
        // QR code contains the guest session URL with room_id
        $guestUrl = config('app.url') . '/guest/' . $room->id;

        $qrCode = EndroidQrCode::create($guestUrl)
            ->setSize(300)
            ->setMargin(10);

        $result = $this->writer->write($qrCode);

        // Store QR code image
        $filename = "qr_codes/rooms/{$room->id}.png";
        Storage::disk('public')->put($filename, $result->getString());

        // Update room with QR code URLs
        $room->update([
            'qr_code' => $room->id, // Unique identifier
            'qr_code_url' => Storage::url($filename),
        ]);

        return $room->qr_code_url;
    }

    /**
     * Generate QR code for multiple rooms (batch operation)
     */
    public function generateBatch(array $roomIds): array
    {
        $urls = [];
        foreach ($roomIds as $roomId) {
            $room = Room::find($roomId);
            if ($room) {
                $urls[$roomId] = $this->generateForRoom($room);
            }
        }
        return $urls;
    }

    /**
     * Download QR code as image file
     */
    public function downloadQrCode(Room $room): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $path = str_replace('/storage', 'app/public', $room->qr_code_url);
        $fullPath = storage_path($path);

        if (!file_exists($fullPath)) {
            throw new \Exception('QR code not found');
        }

        return response()->download($fullPath, "room-{$room->room_number}-qr.png");
    }

    /**
     * Regenerate QR code for a room
     */
    public function regenerateForRoom(Room $room): string
    {
        // Delete old QR code
        if ($room->qr_code_url) {
            $oldPath = str_replace('/storage', 'app/public', $room->qr_code_url);
            $fullPath = storage_path($oldPath);
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }

        // Generate new QR code
        return $this->generateForRoom($room);
    }
}
