<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_booking_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('boat_bookings')->restrictOnDelete();
            $table->string('qr_token_hash', 64)->unique();
            $table->text('qr_token_encrypted');
            $table->integer('ticket_version')->default(1);
            $table->string('pdf_storage_path')->nullable();
            $table->timestampTz('issued_at');
            $table->timestampTz('revoked_at')->nullable();
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_booking_tickets ADD CONSTRAINT boat_booking_tickets_version_check CHECK (ticket_version > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_booking_tickets');
    }
};
