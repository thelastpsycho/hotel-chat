<?php

namespace Database\Factories;

use App\Models\ServiceRequest;
use App\Models\Department;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceRequest>
 */
class ServiceRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'in_progress', 'completed']);
        $createdAt = fake()->dateTimeBetween('-30 days', 'now');

        return [
            'id' => fake()->uuid(),
            'conversation_id' => null,
            'room_id' => Room::inRandomOrder()->first()->id ?? Room::factory(),
            'hotel_id' => function (array $attributes) {
                $room = Room::find($attributes['room_id']);
                return $room ? $room->hotel_id : null;
            },
            'department_id' => Department::inRandomOrder()->first()->id ?? Department::factory(),
            'message_id' => null,
            'status' => $status,
            'is_urgent' => fake()->boolean(20), // 20% urgent
            'description' => fake()->randomElement([
                'Towel needed in bathroom',
                'Air conditioning not working',
                'Extra pillows requested',
                'Room service - late dinner order',
                'WiFi connection issues',
                'Toilet clogged',
                'Need extra blanket',
                'TV remote not working',
                'Requesting early check-out',
                'Noise complaint from next room',
                'Hot water not working',
                'Need iron and ironing board',
                'Mini bar not cooling',
                'Requesting room change',
                'Safe not opening',
                'Light bulb replacement needed',
                'Need adaptors for chargers',
                'Requesting wake-up call',
                'Laundry service needed',
                'Spa appointment booking',
                'Transportation to airport',
            ]),
            'guest_details' => json_encode([
                'name' => fake()->name(),
                'contact' => fake()->optional()->phoneNumber(),
            ]),
            'ai_confidence' => fake()->randomFloat(2, 0.7, 0.99),
            'assigned_staff_id' => $status !== 'pending' ? User::inRandomOrder()->first()->id : null,
            'completed_at' => $status === 'completed' ? fake()->dateTimeBetween($createdAt, 'now') : null,
            'first_staff_response_at' => in_array($status, ['in_progress', 'completed'])
                ? fake()->dateTimeBetween($createdAt, '+2 hours')
                : null,
            'acknowledged_at' => in_array($status, ['in_progress', 'completed'])
                ? fake()->dateTimeBetween($createdAt, '+1 hour')
                : null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    /**
     * Create a completed service request with realistic timeline.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'completed_at' => fake()->dateTimeBetween($attributes['created_at'], '+4 hours'),
            'first_staff_response_at' => fake()->dateTimeBetween($attributes['created_at'], '+30 minutes'),
            'acknowledged_at' => fake()->dateTimeBetween($attributes['created_at'], '+15 minutes'),
        ]);
    }

    /**
     * Create an urgent service request.
     */
    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_urgent' => true,
        ]);
    }

    /**
     * Create a pending service request.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'assigned_staff_id' => null,
            'completed_at' => null,
            'first_staff_response_at' => null,
            'acknowledged_at' => null,
        ]);
    }

    /**
     * Create a service request from specific date.
     */
    public function fromDaysAgo(int $days): static
    {
        return $this->state(fn (array $attributes) => [
            'created_at' => now()->subDays($days)->subMinutes(fake()->numberBetween(0, 1439)),
            'updated_at' => now()->subDays($days),
        ]);
    }
}
