<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_type');
            $table->string('locale', 5);
            $table->string('version');
            $table->string('title');
            $table->text('content');
            $table->timestampTz('published_at')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestampsTz();
            $table->unique(['document_type', 'locale', 'version'], 'legal_documents_type_locale_version_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_documents');
    }
};
