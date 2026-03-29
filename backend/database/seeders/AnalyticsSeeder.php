<?php

namespace Database\Seeders;

use App\Models\ServiceRequest;
use App\Models\Message;
use App\Models\Rating;
use App\Models\Room;
use App\Models\User;
use App\Models\Department;
use App\Models\Conversation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnalyticsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding analytics data...');

        // Get or create demo hotel
        $hotel = DB::table('hotels')->where('name', 'Demo Hotel')->first();
        if (!$hotel) {
            $this->command->error('Demo Hotel not found. Please run AdminUserSeeder first.');
            return;
        }

        // Get departments
        $departments = Department::all();
        if ($departments->isEmpty()) {
            $this->command->error('No departments found. Please run DepartmentSeeder first.');
            return;
        }

        // Get rooms
        $rooms = Room::where('hotel_id', $hotel->id)->get();
        if ($rooms->isEmpty()) {
            $this->command->info('No rooms found. Creating 20 demo rooms...');
            for ($i = 0; $i < 20; $i++) {
                $room = Room::create([
                    'id' => \Illuminate\Support\Str::uuid(),
                    'hotel_id' => $hotel->id,
                    'room_number' => (string) (100 + $i),
                    'floor' => ($i % 10) + 1,
                    'qr_code' => 'room-qr-' . (100 + $i),
                    'qr_code_url' => null,
                    'is_active' => true,
                ]);
                $rooms->push($room);
            }
        }

        // Get admin user
        $admin = User::where('email', 'admin@hotel.com')->first();
        if (!$admin) {
            $this->command->error('Admin user not found. Please run AdminUserSeeder first.');
            return;
        }

        $this->command->info('Creating historical service requests (past 30 days)...');

        // Distribution: 45% completed, 30% in_progress, 25% pending
        $totalRequests = 200;
        $completedCount = (int)($totalRequests * 0.45);
        $inProgressCount = (int)($totalRequests * 0.30);
        $pendingCount = $totalRequests - $completedCount - $inProgressCount;

        $requestsCreated = 0;

        // Create completed requests (distributed over 30 days)
        for ($i = 0; $i < $completedCount; $i++) {
            $daysAgo = rand(1, 30);
            $room = $rooms->random();
            $department = $departments->random();

            $createdAt = now()->subDays($daysAgo)->subMinutes(rand(0, 1439));
            $acknowledgedAt = (clone $createdAt)->addMinutes(rand(5, 120));
            $firstResponseAt = (clone $acknowledgedAt)->addMinutes(rand(5, 60));
            $completedAt = (clone $firstResponseAt)->addMinutes(rand(10, 240));

            // Create conversation first
            $conversation = Conversation::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'room_id' => $room->id,
                'hotel_id' => $hotel->id,
                'guest_identifier' => 'guest-' . $room->room_number,
                'guest_device_id' => null,
                'started_at' => $createdAt,
                'last_message_at' => $completedAt,
                'message_count' => 0,
            ]);

            $request = ServiceRequest::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'conversation_id' => $conversation->id,
                'room_id' => $room->id,
                'hotel_id' => $hotel->id,
                'department_id' => $department->id,
                'message_id' => null,
                'status' => 'completed',
                'is_urgent' => rand(1, 100) <= 15, // 15% urgent
                'description' => $this->getRequestDescription($department),
                'guest_details' => json_encode([
                    'name' => fake()->name(),
                    'contact' => rand(1, 100) <= 30 ? fake()->phoneNumber() : null,
                ]),
                'ai_confidence' => rand(70, 99) / 100,
                'assigned_staff_id' => $admin->id,
                'completed_at' => $completedAt,
                'first_staff_response_at' => $firstResponseAt,
                'acknowledged_at' => $acknowledgedAt,
                'created_at' => $createdAt,
                'updated_at' => $completedAt,
            ]);

            // Create messages for this request
            $this->createMessagesForRequest($request, $room, $conversation, $createdAt, $completedAt);

            // Create rating for completed requests (70% have ratings)
            if (rand(1, 100) <= 70) {
                $rating = $this->getRatingDistribution();
                Rating::create([
                    'id' => \Illuminate\Support\Str::uuid(),
                    'service_request_id' => $request->id,
                    'room_id' => $room->id,
                    'hotel_id' => $hotel->id,
                    'rating' => $rating['stars'],
                    'comment' => $rating['comment'],
                    'rated_at' => (clone $completedAt)->addMinutes(rand(5, 60)),
                ]);
            }

            $requestsCreated++;
        }

        // Create in_progress requests
        for ($i = 0; $i < $inProgressCount; $i++) {
            $daysAgo = rand(0, 7); // More recent
            $room = $rooms->random();
            $department = $departments->random();

            $createdAt = now()->subDays($daysAgo)->subMinutes(rand(0, 1439));
            $acknowledgedAt = (clone $createdAt)->addMinutes(rand(5, 120));
            $firstResponseAt = (clone $acknowledgedAt)->addMinutes(rand(5, 60));

            // Create conversation first
            $conversation = Conversation::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'room_id' => $room->id,
                'hotel_id' => $hotel->id,
                'guest_identifier' => 'guest-' . $room->room_number,
                'guest_device_id' => null,
                'started_at' => $createdAt,
                'last_message_at' => $firstResponseAt,
                'message_count' => 0,
            ]);

            ServiceRequest::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'conversation_id' => $conversation->id,
                'room_id' => $room->id,
                'hotel_id' => $hotel->id,
                'department_id' => $department->id,
                'message_id' => null,
                'status' => 'in_progress',
                'is_urgent' => rand(1, 100) <= 20, // 20% urgent
                'description' => $this->getRequestDescription($department),
                'guest_details' => json_encode([
                    'name' => fake()->name(),
                    'contact' => rand(1, 100) <= 30 ? fake()->phoneNumber() : null,
                ]),
                'ai_confidence' => rand(70, 99) / 100,
                'assigned_staff_id' => $admin->id,
                'completed_at' => null,
                'first_staff_response_at' => $firstResponseAt,
                'acknowledged_at' => $acknowledgedAt,
                'created_at' => $createdAt,
                'updated_at' => $firstResponseAt,
            ]);

            $requestsCreated++;
        }

        // Create pending requests
        for ($i = 0; $i < $pendingCount; $i++) {
            $hoursAgo = rand(0, 48); // Last 48 hours
            $room = $rooms->random();
            $department = $departments->random();

            $createdAt = now()->subHours($hoursAgo)->subMinutes(rand(0, 59));

            // Create conversation first
            $conversation = Conversation::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'room_id' => $room->id,
                'hotel_id' => $hotel->id,
                'guest_identifier' => 'guest-' . $room->room_number,
                'guest_device_id' => null,
                'started_at' => $createdAt,
                'last_message_at' => $createdAt,
                'message_count' => 0,
            ]);

            ServiceRequest::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'conversation_id' => $conversation->id,
                'room_id' => $room->id,
                'hotel_id' => $hotel->id,
                'department_id' => $department->id,
                'message_id' => null,
                'status' => 'pending',
                'is_urgent' => rand(1, 100) <= 25, // 25% urgent for pending
                'description' => $this->getRequestDescription($department),
                'guest_details' => json_encode([
                    'name' => fake()->name(),
                    'contact' => rand(1, 100) <= 40 ? fake()->phoneNumber() : null,
                ]),
                'ai_confidence' => rand(70, 99) / 100,
                'assigned_staff_id' => null,
                'completed_at' => null,
                'first_staff_response_at' => null,
                'acknowledged_at' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $requestsCreated++;
        }

        // Create additional messages for conversations
        $this->command->info('Creating additional conversation messages...');
        for ($i = 0; $i < 150; $i++) {
            $daysAgo = rand(1, 30);
            $room = $rooms->random();
            $createdAt = now()->subDays($daysAgo)->subMinutes(rand(0, 1439));

            // Create conversation for standalone messages
            $conversation = Conversation::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'room_id' => $room->id,
                'hotel_id' => $hotel->id,
                'guest_identifier' => 'guest-' . $room->room_number,
                'guest_device_id' => null,
                'started_at' => $createdAt,
                'last_message_at' => $createdAt,
                'message_count' => 0,
            ]);

            Message::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'conversation_id' => $conversation->id,
                'room_id' => $room->id,
                'hotel_id' => $hotel->id,
                'sender_type' => 'guest',
                'sender_id' => null,
                'content' => $this->getGuestMessage(),
                'is_ai_generated' => rand(1, 100) <= 30,
                'ai_confidence' => rand(70, 99) / 100,
                'created_at' => now()->subDays($daysAgo)->subMinutes(rand(0, 1439)),
                'updated_at' => now()->subDays($daysAgo),
            ]);
        }

        $this->command->info("Analytics data seeded successfully!");
        $this->command->info("Created {$requestsCreated} service requests");
        $this->command->info("Created " . Message::count() . " messages");
        $this->command->info("Created " . Rating::count() . " ratings");
    }

    /**
     * Get a realistic request description based on department.
     */
    private function getRequestDescription($department): string
    {
        $housekeeping = [
            'Towels needed in bathroom',
            'Extra pillows requested',
            'Need extra blanket',
            'Room needs cleaning',
            'Soap and shampoo refill',
            'Toilet paper needed',
            'Need laundry service',
            'Bed needs changing',
            'Need iron and ironing board',
            'Dustbins need emptying',
        ];

        $engineering = [
            'Air conditioning not working',
            'WiFi connection issues',
            'Hot water not working',
            'TV remote not working',
            'Light bulb replacement',
            'Toilet clogged',
            'Safe not opening',
            'Mini bar not cooling',
            'Power outlet not working',
            'Door lock issues',
        ];

        $foodAndBeverage = [
            'Room service - dinner order',
            'Breakfast in room requested',
            'Need bottled water',
            'Mini bar restock needed',
            'Special dietary request',
            'Late night snack order',
            'Coffee machine not working',
            'Need ice buckets',
        ];

        $frontDesk = [
            'Check-out request',
            'Need wake-up call',
            'Transportation to airport',
            'Taxi booking needed',
            'Package delivery',
            'Need extra key card',
            'Checkout time inquiry',
            'Late checkout request',
        ];

        $general = [
            'General assistance needed',
            'Information request',
            'Noise complaint',
            'Requesting room change',
            'Lost item inquiry',
            'Compliment to staff',
            'Suggestion box',
            'Emergency assistance',
        ];

        $deptName = strtolower($department->name ?? '');

        if (str_contains($deptName, 'housekeep')) {
            return $housekeeping[array_rand($housekeeping)];
        } elseif (str_contains($deptName, 'engineer') || str_contains($deptName, 'maintenan')) {
            return $engineering[array_rand($engineering)];
        } elseif (str_contains($deptName, 'food') || str_contains($deptName, 'beverage') || str_contains($deptName, 'f&b')) {
            return $foodAndBeverage[array_rand($foodAndBeverage)];
        } elseif (str_contains($deptName, 'front') || str_contains($deptName, 'desk') || str_contains($deptName, 'concierge')) {
            return $frontDesk[array_rand($frontDesk)];
        }

        return $general[array_rand($general)];
    }

    /**
     * Get a realistic guest message.
     */
    private function getGuestMessage(): string
    {
        return fake()->randomElement([
            'Hi, I need some assistance',
            'Hello, could you help me?',
            'I have a request',
            'Service needed in my room',
            'Quick question please',
            'Can someone come to my room?',
            'I need help with something',
            'Hi there!',
            'Good morning, I have a request',
            'Hello from room',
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
        ]);
    }

    /**
     * Get rating with distribution (70% positive, 20% neutral, 10% negative).
     */
    private function getRatingDistribution(): array
    {
        $rand = rand(1, 100);

        // 70% positive (4-5 stars)
        if ($rand <= 70) {
            return [
                'stars' => rand(4, 5),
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
                ]),
            ];
        }

        // 20% neutral (3 stars)
        if ($rand <= 90) {
            return [
                'stars' => 3,
                'comment' => fake()->randomElement([
                    'Could have been faster.',
                    'Staff was okay but not great.',
                    'Issue resolved but took a while.',
                    'Average service.',
                    'Not the best experience.',
                    'Took longer than expected.',
                ]),
            ];
        }

        // 10% negative (1-2 stars)
        return [
            'stars' => rand(1, 2),
            'comment' => fake()->randomElement([
                'Poor response time.',
                'Not satisfied with the service.',
                'Issue not fully resolved.',
                'Disappointed with the service.',
                'Below average experience.',
                'Would expect better service.',
                'Very slow response.',
            ]),
        ];
    }

    /**
     * Create messages for a service request.
     */
    private function createMessagesForRequest($request, $room, $conversation, $createdAt, $completedAt): void
    {
        // Initial guest message
        Message::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'conversation_id' => $conversation->id,
            'room_id' => $room->id,
            'hotel_id' => $conversation->hotel_id,
            'sender_type' => 'guest',
            'sender_id' => null,
            'content' => $request->description,
            'is_ai_generated' => false,
            'ai_confidence' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        // AI response (70% chance)
        if (rand(1, 100) <= 70) {
            Message::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'conversation_id' => $conversation->id,
                'room_id' => $room->id,
                'hotel_id' => $conversation->hotel_id,
                'sender_type' => 'ai',
                'sender_id' => null,
                'content' => fake()->randomElement([
                    'I\'ve forwarded your request to our team.',
                    'Someone will be with you shortly.',
                    'Your request has been received.',
                    'Thank you for letting us know. We\'ll help you right away.',
                    'I\'ve notified the relevant department.',
                ]),
                'is_ai_generated' => true,
                'ai_confidence' => rand(80, 99) / 100,
                'created_at' => (clone $createdAt)->addSeconds(rand(5, 30)),
                'updated_at' => (clone $createdAt)->addSeconds(rand(5, 30)),
            ]);
        }
    }
}
