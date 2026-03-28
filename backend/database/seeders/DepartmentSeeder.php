<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Housekeeping', 'slug' => 'housekeeping', 'description' => 'Room cleaning and maintenance'],
            ['name' => 'Engineering', 'slug' => 'engineering', 'description' => 'Maintenance and repairs'],
            ['name' => 'Food & Beverage', 'slug' => 'food-beverage', 'description' => 'Dining services and room service'],
            ['name' => 'Front Desk', 'slug' => 'front-desk', 'description' => 'Guest services and concierge'],
            ['name' => 'General', 'slug' => 'general', 'description' => 'General inquiries and other requests'],
        ];

        foreach ($departments as $department) {
            DB::table('departments')->insert([
                'id' => Str::uuid()->toString(),
                'name' => $department['name'],
                'slug' => $department['slug'],
                'description' => $department['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
