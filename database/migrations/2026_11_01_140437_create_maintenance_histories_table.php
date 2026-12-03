<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

public function up(): void
{
    Schema::create('maintenance_histories', function (Blueprint $table) {
        $table->id();

        $table->foreignId('device_id')
              ->constrained('devices')
              ->cascadeOnDelete();

        $table->date('maintenance_date');
        $table->text('content');
        $table->string('performed_by')->nullable();
        $table->text('note')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_histories');
    }
};
