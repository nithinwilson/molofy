<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_booking_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('boat_bookings')->restrictOnDelete();
            $table->string('consent_type');
            $table->string('document_version');
            $table->boolean('accepted');
            $table->timestampTz('accepted_at');
            $table->timestampsTz();
            $table->unique(['booking_id', 'consent_type', 'document_version'], 'boat_booking_consents_version_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_booking_consents');
    }
};
