<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['name' => 'Ruang 101', 'description' => 'Ruang Praktek Umum', 'floor' => '1', 'building' => 'Gedung A'],
            ['name' => 'Ruang 102', 'description' => 'Ruang Praktek Anak', 'floor' => '1', 'building' => 'Gedung A'],
            ['name' => 'Ruang 201', 'description' => 'Ruang Praktek Kandungan', 'floor' => '2', 'building' => 'Gedung A'],
            ['name' => 'Ruang 202', 'description' => 'Ruang Praktek Saraf', 'floor' => '2', 'building' => 'Gedung A'],
            ['name' => 'Ruang 301', 'description' => 'Ruang Bedah', 'floor' => '3', 'building' => 'Gedung B'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}