<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_booking_contact_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('boat_bookings')->restrictOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('mobile_number');
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->char('country_code', 2)->nullable();
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE INDEX boat_booking_contact_details_email_lower_index ON boat_booking_contact_details (LOWER(email))');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_booking_contact_details');
    }
};
