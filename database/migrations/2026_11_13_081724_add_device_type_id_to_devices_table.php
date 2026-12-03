<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->foreignId('device_type_id')
                ->nullable()
                ->after('device_type')
                ->constrained('device_types')
                ->restrictOnDelete();
        });

        // Chuyển loại thiết bị cũ sang khóa ngoại mới
        DB::statement("
            UPDATE devices
            JOIN device_types
                ON devices.device_type = device_types.name
            SET devices.device_type_id = device_types.id
        ");
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropConstrainedForeignId('device_type_id');
        });
    }
};