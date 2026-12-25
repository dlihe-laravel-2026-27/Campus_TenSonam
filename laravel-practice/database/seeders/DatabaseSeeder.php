<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\Event;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cultural = Club::create(['name' => 'Cultural Club']);
        $technical = Club::create(['name' => 'Technical Club']);
        $sports = Club::create(['name' => 'Sports Club']);

        Event::create([
            'club_id' => $cultural->id,
            'title' => 'Annual Cultural Fest',
            'description' => 'A celebration of music, dance and culture.',
            'venue' => 'College Auditorium',
            'event_date' => '2026-12-28',
            'event_time' => '10:00:00',
            'capacity' => 200,
        ]);

        Event::create([
            'club_id' => $technical->id,
            'title' => 'Web Development Workshop',
            'description' => 'Learn HTML, CSS, JavaScript and Laravel.',
            'venue' => 'Computer Lab',
            'event_date' => '2026-12-29',
            'event_time' => '11:30:00',
            'capacity' => 50,
        ]);

        Event::create([
            'club_id' => $sports->id,
            'title' => 'Sports Day',
            'description' => 'Inter-college sports competitions.',
            'venue' => 'College Ground',
            'event_date' => '2027-01-05',
            'event_time' => '09:00:00',
            'capacity' => 300,
        ]);
    }
}