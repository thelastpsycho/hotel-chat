<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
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
        return [
            'id' => Str::uuid(),
            'hotel_id' => HotelFactory::new(),
            'room_number' => (string) fake()->numberBetween(100, 999),
            'floor' => fake()->numberBetween(1, 10),
            'qr_code' => null,
            'qr_code_url' => null,
            'is_active' => true,
        ];
    }
}
