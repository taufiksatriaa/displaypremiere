<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\Video;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@rsmitra.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        // Create sample doctors
        $doctors = [
            [
                'name' => 'Dr. Ahmad Santoso, Sp.PD',
                'specialization' => 'Spesialis Penyakit Dalam',
                'poli' => 'umum',
                'is_active' => true
            ],
            [
                'name' => 'Dr. Siti Nurhaliza, Sp.A',
                'specialization' => 'Spesialis Anak',
                'poli' => 'anak',
                'is_active' => true
            ],
            [
                'name' => 'Dr. Budi Hartono, Sp.OG',
                'specialization' => 'Spesialis Kandungan',
                'poli' => 'kandungan',
                'is_active' => true
            ],
            [
                'name' => 'Dr. Maya Sari, Sp.JP',
                'specialization' => 'Spesialis Jantung',
                'poli' => 'jantung',
                'is_active' => true
            ],
            [
                'name' => 'Dr. Andi Wijaya, Sp.M',
                'specialization' => 'Spesialis Mata',
                'poli' => 'mata',
                'is_active' => true
            ]
        ];

        foreach ($doctors as $doctorData) {
            $doctor = Doctor::create($doctorData);
            
            // Create schedules for each doctor
            $schedules = [
                [
                    'doctor_id' => $doctor->id,
                    'day' => 'Senin',
                    'start_time' => '08:00',
                    'end_time' => '12:00',
                    'room' => 'Ruang ' . ($doctor->id + 100),
                    'is_active' => true
                ],
                [
                    'doctor_id' => $doctor->id,
                    'day' => 'Rabu',
                    'start_time' => '13:00',
                    'end_time' => '17:00',
                    'room' => 'Ruang ' . ($doctor->id + 100),
                    'is_active' => true
                ],
                [
                    'doctor_id' => $doctor->id,
                    'day' => 'Jumat',
                    'start_time' => '08:00',
                    'end_time' => '12:00',
                    'room' => 'Ruang ' . ($doctor->id + 100),
                    'is_active' => true
                ]
            ];
            
            foreach ($schedules as $scheduleData) {
                Schedule::create($scheduleData);
            }
        }

        // Create sample videos
        $videos = [
            [
                'title' => 'Video Promosi Rumah Sakit',
                'description' => 'Video promosi umum rumah sakit',
                'file_path' => 'videos/sample1.mp4',
                'poli' => null, // untuk semua poli
                'duration' => 120,
                'order' => 1,
                'is_active' => true
            ],
            [
                'title' => 'Layanan Poli Anak',
                'description' => 'Video promosi khusus poli anak',
                'file_path' => 'videos/sample2.mp4',
                'poli' => 'anak',
                'duration' => 90,
                'order' => 2,
                'is_active' => true
            ],
            [
                'title' => 'Kesehatan Jantung',
                'description' => 'Video edukasi kesehatan jantung',
                'file_path' => 'videos/sample3.mp4',
                'poli' => 'jantung',
                'duration' => 150,
                'order' => 3,
                'is_active' => true
            ]
        ];

        foreach ($videos as $videoData) {
            Video::create($videoData);
        }
    }
}
