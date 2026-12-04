<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Seasons that raise or lower experience prices by a amount.
     */
    public function up(): void
    {
        Schema::create('seasons', function (Blueprint $table) {
            $table->id();
            $table->jsonb('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedSmallInteger('priority')->default(0)->comment('Highest priority wins when seasons overlap');
            $table->boolean('active')->default(true)->comment('If the season is active');

            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seasons');
    }
};
