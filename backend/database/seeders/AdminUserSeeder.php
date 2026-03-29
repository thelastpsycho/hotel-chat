<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a default hotel
        $hotel = \App\Models\Hotel::firstOrCreate(
            ['name' => 'Demo Hotel'],
            [
                'address' => '123 Demo Street',
                'phone' => '+1-555-0123',
                'email' => 'info@demohotel.com',
                'settings' => json_encode([
                    'logo_url' => null,
                    'primary_color' => '#3b82f6',
                    'secondary_color' => '#10b981',
                    'notification_defaults' => [
                        'telegram_enabled' => false,
                        'browser_enabled' => true,
                    ],
                ]),
            ]
        );

        // Create admin user
        \App\Models\User::firstOrCreate(
            ['email' => 'admin@hotel.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'hotel_id' => $hotel->id,
                'role' => 'admin',
                'telegram_id' => null,
            ]
        );

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@hotel.com');
        $this->command->info('Password: password');
    }
}
