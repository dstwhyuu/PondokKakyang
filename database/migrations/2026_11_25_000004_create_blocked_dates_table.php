<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blocked_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('source', ['agoda', 'whatsapp', 'maintenance', 'manual'])->default('manual');
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->index(['room_id', 'start_date', 'end_date'], 'blocked_dates_range_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_dates');
    }
};
