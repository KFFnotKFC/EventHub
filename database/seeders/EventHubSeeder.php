<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EventHubSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Administrator EventHub',
                'email' => 'admin@eventhub.test',
                'role' => 'admin',
                'participant_type' => null,
            ],
            [
                'name' => 'Penyelenggara Event',
                'email' => 'organizer@eventhub.test',
                'role' => 'organizer',
                'participant_type' => null,
            ],
            [
                'name' => 'Mahasiswa EventHub',
                'email' => 'mahasiswa@eventhub.test',
                'role' => 'participant',
                'participant_type' => 'mahasiswa',
            ],
            [
                'name' => 'Dosen EventHub',
                'email' => 'dosen@eventhub.test',
                'role' => 'participant',
                'participant_type' => 'dosen',
            ],
            [
                'name' => 'Staff EventHub',
                'email' => 'staff@eventhub.test',
                'role' => 'participant',
                'participant_type' => 'staff',
            ],
            [
                'name' => 'Peserta Umum',
                'email' => 'umum@eventhub.test',
                'role' => 'participant',
                'participant_type' => 'umum',
            ],
        ];

        foreach ($accounts as $account) {
            DB::table('users')->updateOrInsert(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('EventHub123!'),
                    'role' => $account['role'],
                    'participant_type' => $account['participant_type'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $organizer = DB::table('users')
            ->where('email', 'organizer@eventhub.test')
            ->first();

        DB::table('organizer_profiles')->updateOrInsert(
            ['user_id' => $organizer->id],
            [
                'organization_name' => 'Campus Event Organizer',
                'organization_type' => 'internal',
                'description' => 'Penyelenggara kegiatan kampus.',
                'contact_person' => 'Event Coordinator',
                'contact_phone' => '081234567890',
                'verification_status' => 'verified',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $categories = [
            'Seminar',
            'Workshop',
            'Kompetisi',
            'Webinar',
            'Pelatihan',
            'Festival',
            'Pengabdian Masyarakat',
            'Career Fair',
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name' => $category],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}