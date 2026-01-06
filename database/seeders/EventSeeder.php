<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // Get first organizer or create one
        $organizer = Organizer::first();
        
        if (!$organizer) {
            $organizer = Organizer::create([
                'name' => 'Event Coordinator',
                'email' => 'coordinator@pup.edu.ph',
                'password' => bcrypt('password'),
                'phone' => '09123456789',
            ]);
        }

        $events = [
            [
                'title' => 'Level-Up Seminar',
                'description' => 'Professional development workshop for IT students',
                'location' => 'COMP 401',
                'course' => 'CS',
                'event_date' => now()->addDays(3),
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'max_participants' => 50,
                'status' => 'upcoming',
            ],
            [
                'title' => 'Innovation Fair 2026',
                'description' => 'Showcase of student projects and innovations',
                'location' => 'Main Auditorium',
                'course' => 'IT',
                'event_date' => now()->addDays(15),
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'max_participants' => 200,
                'status' => 'upcoming',
            ],
            [
                'title' => 'Career Development Workshop',
                'description' => 'Learn about career opportunities in tech',
                'location' => 'COMP 201',
                'course' => 'CS',
                'event_date' => now()->addDays(7),
                'start_time' => '14:00:00',
                'end_time' => '17:00:00',
                'max_participants' => 30,
                'status' => 'upcoming',
            ],
            [
                'title' => 'Tech Talk: AI & Machine Learning',
                'description' => 'Guest speaker from industry',
                'location' => 'COMP 301',
                'course' => 'IT',
                'event_date' => now()->addDays(10),
                'start_time' => '15:00:00',
                'end_time' => '18:00:00',
                'max_participants' => 40,
                'status' => 'upcoming',
            ],
        ];

        foreach ($events as $eventData) {
            Event::create(array_merge($eventData, [
                'organizer_id' => $organizer->id,
                'qr_code' => 'EVT-' . strtoupper(Str::random(12)),
            ]));
        }
    }
}
