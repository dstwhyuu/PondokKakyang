<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 50)->unique();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->string('guest_name', 150);
            $table->string('guest_email', 150);
            $table->string('guest_phone', 30);
            $table->text('special_requests')->nullable();
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedTinyInteger('total_nights');
            $table->unsignedBigInteger('total_price');
            $table->enum('payment_status', ['pending', 'paid', 'expired', 'cancelled'])->default('pending');
            $table->string('payment_method', 50)->nullable();
            $table->string('snap_token', 255)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['room_id', 'payment_status', 'check_in', 'check_out'], 'bookings_availability_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
