<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roomNumber = fake()->numberBetween(100, 999);
        return [
            'hotel_id' => Str::uuid()->toString(),
            'room_number' => (string) $roomNumber,
            'qr_code' => 'room-' . Str::uuid()->toString(),
            'qr_code_url' => null,
            'is_active' => true,
            'floor' => fake()->numberBetween(1, 20),
        ];
    }
}
