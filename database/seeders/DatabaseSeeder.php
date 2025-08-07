<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Room;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create sample rooms
        $this->createSampleRooms();
    }

    private function createSampleRooms(): void
    {
        $rooms = [
            // College Building Rooms
            ['room_name' => 'COL101', 'capacity' => 40, 'is_lab' => false],
            ['room_name' => 'COL102', 'capacity' => 35, 'is_lab' => false],
            ['room_name' => 'COL103', 'capacity' => 45, 'is_lab' => false],
            ['room_name' => 'COL201', 'capacity' => 30, 'is_lab' => false],
            ['room_name' => 'COL202', 'capacity' => 40, 'is_lab' => false],
            ['room_name' => 'COL203', 'capacity' => 35, 'is_lab' => false],
            ['room_name' => 'COL301', 'capacity' => 50, 'is_lab' => false],
            ['room_name' => 'COL302', 'capacity' => 45, 'is_lab' => false],
            ['room_name' => 'COL303', 'capacity' => 40, 'is_lab' => false],
            ['room_name' => 'COL401', 'capacity' => 35, 'is_lab' => false],
            ['room_name' => 'COL402', 'capacity' => 30, 'is_lab' => false],
            ['room_name' => 'COL403', 'capacity' => 40, 'is_lab' => false],
            
            // Annex Building Rooms
            ['room_name' => 'ANN101', 'capacity' => 25, 'is_lab' => false],
            ['room_name' => 'ANN102', 'capacity' => 30, 'is_lab' => false],
            ['room_name' => 'ANN103', 'capacity' => 35, 'is_lab' => false],
            ['room_name' => 'ANN201', 'capacity' => 40, 'is_lab' => false],
            ['room_name' => 'ANN202', 'capacity' => 45, 'is_lab' => false],
            ['room_name' => 'ANN203', 'capacity' => 30, 'is_lab' => false],
            
            // Lab Rooms
            ['room_name' => 'LAB101', 'capacity' => 25, 'is_lab' => true],
            ['room_name' => 'LAB102', 'capacity' => 30, 'is_lab' => true],
            ['room_name' => 'LAB103', 'capacity' => 20, 'is_lab' => true],
            ['room_name' => 'LAB201', 'capacity' => 25, 'is_lab' => true],
            ['room_name' => 'LAB202', 'capacity' => 30, 'is_lab' => true],
            ['room_name' => 'LAB203', 'capacity' => 20, 'is_lab' => true],
            ['room_name' => 'LAB301', 'capacity' => 25, 'is_lab' => true],
            ['room_name' => 'LAB302', 'capacity' => 30, 'is_lab' => true],
            ['room_name' => 'LAB303', 'capacity' => 20, 'is_lab' => true],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
