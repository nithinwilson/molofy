<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Seasons that raise or lower trip prices by a amount.
     */
    public function up(): void
    {
        Schema::create('seasons', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('price_modifier_percent', 6, 3)->comment('Seasonal price modifier percentage + or -');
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
