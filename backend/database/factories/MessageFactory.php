<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $room = Room::inRandomOrder()->first();
        $createdAt = fake()->dateTimeBetween('-30 days', 'now');

        return [
            'id' => fake()->uuid(),
            'conversation_id' => null,
            'room_id' => $room ? $room->id : Room::factory(),
            'hotel_id' => $room ? $room->hotel_id : null,
            'sender_type' => 'guest',
            'sender_id' => null,
            'content' => fake()->randomElement([
                'Hi, I need some assistance',
                'Hello, could you help me?',
                'I have a request',
                'Service needed in my room',
                'Quick question please',
                'Can someone come to my room?',
                'I need help with something',
                'Hi there!',
                'Good morning, I have a request',
                'Hello from room {{room_number}}',
                'Excuse me, I need assistance',
                'Could you send someone up?',
                'I have an issue in my room',
                'Please help with...',
                'Is room service available?',
                'What are the breakfast hours?',
                'I need extra towels',
                'The WiFi is not working',
                'How do I connect to the internet?',
                'Do you have a restaurant?',
                'Can I get a late checkout?',
                'I need a wake-up call',
                'What\'s the checkout time?',
                'Is the gym open now?',
                'Can I book a spa treatment?',
                'I need transportation',
                'Is there a shuttle service?',
                'My key card stopped working',
                'The TV remote is missing',
                'Can I get more pillows?',
                'I need a doctor',
                'Is there a pharmacy nearby?',
                'Can you recommend a restaurant?',
                'I need laundry service',
                'The AC is too cold',
                'The room is too hot',
                'There\'s a leak in the bathroom',
                'I found something in my room',
                'Can I change rooms?',
                'I lost my key',
            ]),
            'is_ai_generated' => fake()->boolean(30), // 30% AI generated
            'ai_confidence' => fake()->randomFloat(2, 0.5, 0.99),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    /**
     * Create a message from a guest.
     */
    public function fromGuest(): static
    {
        return $this->state(fn (array $attributes) => [
            'sender_type' => 'guest',
            'sender_id' => null,
            'is_ai_generated' => false,
        ]);
    }

    /**
     * Create a message from AI.
     */
    public function fromAI(): static
    {
        return $this->state(fn (array $attributes) => [
            'sender_type' => 'ai',
            'sender_id' => null,
            'is_ai_generated' => true,
            'ai_confidence' => fake()->randomFloat(2, 0.8, 0.99),
        ]);
    }

    /**
     * Create a message from staff.
     */
    public function fromStaff(): static
    {
        return $this->state(fn (array $attributes) => [
            'sender_type' => 'staff',
            'sender_id' => \App\Models\User::inRandomOrder()->first()->id ?? null,
            'is_ai_generated' => false,
        ]);
    }

    /**
     * Create a message from specific date.
     */
    public function fromDaysAgo(int $days): static
    {
        return $this->state(fn (array $attributes) => [
            'created_at' => now()->subDays($days)->subMinutes(fake()->numberBetween(0, 1439)),
            'updated_at' => now()->subDays($days),
        ]);
    }
}
