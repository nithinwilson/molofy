<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('template_code');
            $table->string('locale', 5);
            $table->string('subject');
            $table->text('body');
            $table->integer('version');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->unique(['template_code', 'locale', 'version'], 'email_templates_code_locale_version_unique');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE email_templates ADD CONSTRAINT email_templates_version_check CHECK (version > 0)');
            DB::statement('CREATE UNIQUE INDEX email_templates_active_code_locale_unique ON email_templates (template_code, locale) WHERE is_active');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('email_templates');
    }
};
