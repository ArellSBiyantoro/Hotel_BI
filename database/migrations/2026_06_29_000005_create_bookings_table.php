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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('guest_name', 100);
            $table->string('guest_phone', 20);
            $table->dateTime('check_in_time');
            $table->dateTime('expected_check_out');
            $table->dateTime('check_out_time')->nullable();
            $table->enum('duration_selected', ['full_time', '10_hours']);
            $table->integer('duration_qty')->default(1);
            $table->string('payment_method', 50);
            $table->integer('total_price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
