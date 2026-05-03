<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reservation_code')->unique();
            $table->foreignId('table_id')->constrained('tables')->restrictOnDelete();
            $table->string('name');
            $table->string('phone', 20);
            $table->string('email');
            $table->date('date');
            $table->string('time', 5); // "08:00", "10:00", dll (time slot)
            $table->integer('people_count');
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])
                  ->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            // ANTI DOUBLE BOOKING: satu meja hanya boleh 1 reservasi aktif per slot
            $table->unique(['table_id', 'date', 'time'], 'unique_table_slot');

            $table->index(['date', 'time']);
            $table->index('status');
            $table->index('reservation_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
