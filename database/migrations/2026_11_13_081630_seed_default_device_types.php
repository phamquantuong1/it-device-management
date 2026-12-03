<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('device_types')->insert([
            [
                'name' => 'Computer',
                'description' => 'Máy tính để bàn',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Laptop',
                'description' => 'Máy tính xách tay',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Monitor',
                'description' => 'Màn hình máy tính',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Printer',
                'description' => 'Máy in',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Projector',
                'description' => 'Máy chiếu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('device_types')
            ->whereIn('name', [
                'Computer',
                'Laptop',
                'Monitor',
                'Printer',
                'Projector',
            ])
            ->delete();
    }
};