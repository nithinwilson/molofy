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
        Schema::table('users', function (Blueprint $table) {
            $table->string('contact_person')->nullable()->after('name');
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('scan_pin_hash')->nullable();
            $table->string('scan_token_hash')->nullable()->unique();
            $table->enum('status', ['active', 'inactive'])->default('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['scan_token_hash']);
            $table->dropColumn([
                'contact_person',
                'phone',
                'scan_pin_hash',
                'scan_token_hash',
                'status',
            ]);
        });
    }
};
