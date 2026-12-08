<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Historické priemerné teploty pre každú destináciu a každý mesiac
        Schema::create('monthly_temperatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('month'); // 1-12
            $table->decimal('avg_temp', 4, 1);    // Priemerná teplota
            $table->decimal('min_temp', 4, 1);    // Priemerné minimum
            $table->decimal('max_temp', 4, 1);    // Priemerné maximum
            $table->timestamps();

            $table->unique(['destination_id', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_temperatures');
    }
};
