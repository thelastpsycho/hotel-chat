<?php

namespace Database\Factories;

use App\Models\Rating;
use App\Models\Room;
use App\Models\ServiceRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rating>
 */
class RatingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $room = Room::inRandomOrder()->first();
        $rating = fake()->numberBetween(1, 5);
        $createdAt = fake()->dateTimeBetween('-30 days', 'now');

        return [
            'id' => fake()->uuid(),
            'service_request_id' => ServiceRequest::inRandomOrder()->first()->id ?? null,
            'room_id' => $room ? $room->id : null,
            'hotel_id' => $room ? $room->hotel_id : null,
            'rating' => $rating,
            'comment' => fake()->randomElement([
                'Great service, very quick response!',
                'Staff was helpful and friendly.',
                'Issue was resolved promptly.',
                'Very satisfied with the service.',
                'Excellent work, thank you!',
                'Quick and efficient service.',
                'Staff went above and beyond.',
                'Problem solved perfectly.',
                'Very professional service.',
                'Happy with the resolution.',
                'Good service overall.',
                'Thank you for the help.',
                'Staff was courteous and helpful.',
                'Issue taken care of quickly.',
                'Great experience!',
                null, // Some ratings don't have comments
                null,
                null,
                'Could have been faster.',
                'Staff was okay but not great.',
                'Issue resolved but took a while.',
                'Average service.',
                'Not the best experience.',
                'Took longer than expected.',
                'Poor response time.',
                'Not satisfied with the service.',
                'Issue not fully resolved.',
                'Disappointed with the service.',
                'Below average experience.',
                'Would expect better service.',
                'Very slow response.',
                'Unhappy with the resolution.',
                'Terrible service, very disappointed.',
                'Worst experience ever.',
            ]),
            'rated_at' => $createdAt,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    /**
     * Create a positive rating (4-5 stars).
     */
    public function positive(): static
    {
        return $this->state(fn (array $attributes) => [
            'rating' => fake()->numberBetween(4, 5),
            'comment' => fake()->randomElement([
                'Great service, very quick response!',
                'Staff was helpful and friendly.',
                'Issue was resolved promptly.',
                'Very satisfied with the service.',
                'Excellent work, thank you!',
                'Quick and efficient service.',
                'Staff went above and beyond.',
                'Problem solved perfectly.',
                'Very professional service.',
                'Happy with the resolution.',
                'Good service overall.',
                'Thank you for the help!',
                'Amazing service, exceeded expectations!',
                'Outstanding work!',
                'Fantastic response time!',
            ]),
        ]);
    }

    /**
     * Create a neutral rating (3 stars).
     */
    public function neutral(): static
    {
        return $this->state(fn (array $attributes) => [
            'rating' => 3,
            'comment' => fake()->randomElement([
                'Could have been faster.',
                'Staff was okay but not great.',
                'Issue resolved but took a while.',
                'Average service.',
                'Not the best experience.',
                'Took longer than expected.',
                'Service was acceptable.',
                'It was fine, nothing special.',
                'Got the job done.',
                'Average response time.',
            ]),
        ]);
    }

    /**
     * Create a negative rating (1-2 stars).
     */
    public function negative(): static
    {
        return $this->state(fn (array $attributes) => [
            'rating' => fake()->numberBetween(1, 2),
            'comment' => fake()->randomElement([
                'Poor response time.',
                'Not satisfied with the service.',
                'Issue not fully resolved.',
                'Disappointed with the service.',
                'Below average experience.',
                'Would expect better service.',
                'Very slow response.',
                'Unhappy with the resolution.',
                'Terrible service, very disappointed.',
                'Worst experience ever.',
                'Staff was unhelpful.',
                'Issue still not resolved.',
                'Very poor communication.',
                'Would not recommend.',
            ]),
        ]);
    }

    /**
     * Create a rating from specific date.
     */
    public function fromDaysAgo(int $days): static
    {
        return $this->state(fn (array $attributes) => [
            'rated_at' => now()->subDays($days)->subMinutes(fake()->numberBetween(0, 1439)),
            'created_at' => now()->subDays($days),
            'updated_at' => now()->subDays($days),
        ]);
    }
}
