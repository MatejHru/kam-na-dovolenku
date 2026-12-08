<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Typy dovolenky
        Schema::create('destination_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');   // napr. "more a pláž"
            $table->string('slug');   // napr. "beach"
            $table->timestamps();
        });

        // Pivot tabuľka: destinácia môže mať viac typov
        Schema::create('destination_destination_type', function (Blueprint $table) {
            $table->foreignId('destination_id')->constrained()->onDelete('cascade');
            $table->foreignId('destination_type_id')->constrained()->onDelete('cascade');
            $table->primary(['destination_id', 'destination_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destination_destination_type');
        Schema::dropIfExists('destination_types');
    }
};
