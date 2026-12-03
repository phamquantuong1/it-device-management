<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_histories', function (Blueprint $table) {
            $table->string('assigned_employee_name')
                ->nullable()
                ->after('performed_by');
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_histories', function (Blueprint $table) {
            $table->dropColumn('assigned_employee_name');
        });
    }
};