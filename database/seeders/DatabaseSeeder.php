<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users (Owner & Admin)
        DB::table('users')->insert([
            [
                'username' => 'owner',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 2. Seed Room Types (Tipe A sampai E)
        $roomTypes = ['Tipe A', 'Tipe B', 'Tipe C', 'Tipe D', 'Tipe E'];
        $typeIds = [];
        foreach ($roomTypes as $name) {
            $typeIds[$name] = DB::table('room_types')->insertGetId([
                'type_name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 3. Seed Rooms
        $roomsData = [
            ['room_number' => '101', 'type' => 'Tipe A', 'status' => 'available'],
            ['room_number' => '102', 'type' => 'Tipe A', 'status' => 'available'],
            ['room_number' => '201', 'type' => 'Tipe B', 'status' => 'occupied'],
            ['room_number' => '202', 'type' => 'Tipe B', 'status' => 'available'],
            ['room_number' => '301', 'type' => 'Tipe C', 'status' => 'available'],
            ['room_number' => '302', 'type' => 'Tipe C', 'status' => 'maintenance'],
            ['room_number' => '401', 'type' => 'Tipe D', 'status' => 'available'],
            ['room_number' => '501', 'type' => 'Tipe E', 'status' => 'available'],
        ];

        $roomIds = [];
        foreach ($roomsData as $room) {
            $roomIds[$room['room_number']] = DB::table('rooms')->insertGetId([
                'room_type_id' => $typeIds[$room['type']],
                'room_number' => $room['room_number'],
                'status' => $room['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 4. Seed Rates
        $basePrices = [
            'Tipe A' => 150000,
            'Tipe B' => 200000,
            'Tipe C' => 300000,
            'Tipe D' => 450000,
            'Tipe E' => 600000,
        ];

        foreach ($basePrices as $typeName => $basePrice) {
            $typeId = $typeIds[$typeName];
            
            DB::table('rates')->insert([
                // Weekday - 10 Hours
                [
                    'room_type_id' => $typeId,
                    'duration' => '10_hours',
                    'day_type' => 'weekday',
                    'price' => $basePrice * 0.7, // 70% of base
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                // Weekday - Full Time
                [
                    'room_type_id' => $typeId,
                    'duration' => 'full_time',
                    'day_type' => 'weekday',
                    'price' => $basePrice,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                // Weekend/Holiday - 10 Hours
                [
                    'room_type_id' => $typeId,
                    'duration' => '10_hours',
                    'day_type' => 'weekend_holiday',
                    'price' => $basePrice * 0.85, // 85% of base
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                // Weekend/Holiday - Full Time
                [
                    'room_type_id' => $typeId,
                    'duration' => 'full_time',
                    'day_type' => 'weekend_holiday',
                    'price' => $basePrice * 1.2, // 120% of base
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // 5. Seed Bookings
        DB::table('bookings')->insert([
            [
                'room_id' => $roomIds['201'],
                'guest_name' => 'Budi Santoso',
                'guest_phone' => '081234567890',
                'check_in_time' => now()->subHours(5),
                'expected_check_out' => now()->subHours(5)->addHours(10),
                'check_out_time' => null,
                'duration_selected' => '10_hours',
                'duration_qty' => 1,
                'payment_method' => 'Cash',
                'total_price' => 140000, // Tipe B 10h weekday price
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'room_id' => $roomIds['102'],
                'guest_name' => 'Siti Aminah',
                'guest_phone' => '089876543210',
                'check_in_time' => now()->subDays(2),
                'expected_check_out' => now()->subDays(2)->addDays(1),
                'check_out_time' => now()->subDays(1),
                'duration_selected' => 'full_time',
                'duration_qty' => 1,
                'payment_method' => 'Transfer Bank',
                'total_price' => 150000, // Tipe A full time weekday
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
