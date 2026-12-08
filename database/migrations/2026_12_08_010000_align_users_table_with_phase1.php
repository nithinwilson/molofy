<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'first_name')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('first_name')->nullable());
        }

        if (! Schema::hasColumn('users', 'last_name')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('last_name')->nullable());
        }

        DB::statement(<<<'SQL'
            UPDATE users
            SET first_name = COALESCE(first_name, NULLIF(split_part(name, ' ', 1), ''), ''),
                last_name = COALESCE(last_name, NULLIF(btrim(substr(name, length(split_part(name, ' ', 1)) + 1)), ''), '')
            SQL);
        DB::statement('ALTER TABLE users ALTER COLUMN first_name SET NOT NULL');
        DB::statement('ALTER TABLE users ALTER COLUMN last_name SET NOT NULL');

        if (! Schema::hasColumn('users', 'is_platform_admin')) {
            Schema::table('users', fn (Blueprint $table) => $table->boolean('is_platform_admin')->default(false));
        }

        if (! Schema::hasColumn('users', 'preferred_language')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('preferred_language', 5)->default('de'));
        }

        if (! Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', fn (Blueprint $table) => $table->boolean('is_active')->default(true));
        }

        if (! Schema::hasColumn('users', 'last_login_at')) {
            Schema::table('users', fn (Blueprint $table) => $table->timestampTz('last_login_at')->nullable());
        }

        if (Schema::hasColumn('users', 'scan_token_hash')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropUnique(['scan_token_hash']);
            });
        }

        $columnsToDrop = array_values(array_filter(
            ['scan_pin_hash', 'scan_token_hash', 'contact_person', 'status'],
            fn (string $column): bool => Schema::hasColumn('users', $column),
        ));

        if ($columnsToDrop !== []) {
            Schema::table('users', function (Blueprint $table) use ($columnsToDrop): void {
                $table->dropColumn($columnsToDrop);
            });
        }

        DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS users_email_lower_unique ON users (LOWER(email))');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS users_email_lower_unique');

        foreach (['last_login_at', 'is_active', 'preferred_language', 'is_platform_admin', 'last_name', 'first_name'] as $column) {
            if (Schema::hasColumn('users', $column)) {
                Schema::table('users', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }

        if (! Schema::hasColumn('users', 'contact_person')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('contact_person')->nullable());
        }

        if (! Schema::hasColumn('users', 'scan_pin_hash')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('scan_pin_hash')->nullable());
        }

        if (! Schema::hasColumn('users', 'scan_token_hash')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('scan_token_hash')->nullable()->unique());
        }

        if (! Schema::hasColumn('users', 'status')) {
            Schema::table('users', fn (Blueprint $table) => $table->enum('status', ['active', 'inactive'])->default('active'));
        }
    }
};
