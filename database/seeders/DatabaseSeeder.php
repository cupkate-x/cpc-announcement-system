<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create a default admin user
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Seed sample announcements
        $announcements = [
            [
                'title'          => 'Welcome to Our New Announcement System!',
                'content'        => 'We are thrilled to introduce our brand-new announcement system. This platform allows the team to stay updated with the latest news, upcoming events, and important reminders. Browse through posts, search for topics, and filter by category.',
                'category'       => 'News',
                'is_highlighted' => true,
                'published_at'   => now(),
            ],
            [
                'title'          => 'Annual Company Picnic – Save the Date',
                'content'        => 'Join us for our annual company picnic on July 15! Families are welcome. The event will be held at Riverside Park from 10:00 AM to 5:00 PM. Food, games, and prizes await. Please RSVP by June 30.',
                'category'       => 'Event',
                'is_highlighted' => false,
                'published_at'   => now()->subDays(1),
            ],
            [
                'title'          => 'Q2 Performance Reviews Due This Friday',
                'content'        => 'This is a friendly reminder that Q2 performance review submissions are due this Friday by 5:00 PM. Please log in to the HR portal and complete all required sections. Late submissions may affect the review timeline.',
                'category'       => 'Reminder',
                'is_highlighted' => false,
                'published_at'   => now()->subDays(2),
            ],
            [
                'title'          => 'New Office Hours Starting June 1',
                'content'        => 'Starting June 1, the office will operate under revised hours: Monday–Friday from 8:00 AM to 6:00 PM. The reception desk will be staffed during these hours. Remote work policies remain unchanged.',
                'category'       => 'News',
                'is_highlighted' => false,
                'published_at'   => now()->subDays(3),
            ],
            [
                'title'          => 'Team Building Workshop – Register Now',
                'content'        => 'A team building workshop is scheduled for June 20. Seats are limited to 30 participants. Topics include communication, collaboration, and conflict resolution. Registration closes June 10.',
                'category'       => 'Event',
                'is_highlighted' => false,
                'published_at'   => now()->subDays(5),
            ],
            [
                'title'          => 'System Maintenance Notice',
                'content'        => 'Our IT systems will undergo scheduled maintenance this Saturday from 11:00 PM to 2:00 AM. All services including email, intranet, and file sharing will be temporarily unavailable. Please plan accordingly.',
                'category'       => 'Reminder',
                'is_highlighted' => false,
                'published_at'   => now()->subDays(7),
            ],
        ];

        foreach ($announcements as $data) {
            $admin->announcements()->create($data);
        }
    }
}
