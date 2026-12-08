<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // Názov mesta/destinácie
            $table->string('country');            // Krajina
            $table->string('country_code', 2);   // ISO kód krajiny (napr. IT, FR)
            $table->string('capital');            // Hlavné mesto krajiny
            $table->string('currency_code', 3);  // ISO kód meny (napr. USD, JPY)
            $table->decimal('latitude', 10, 6);  // Zemepisná šírka (pre počasie)
            $table->decimal('longitude', 10, 6); // Zemepisná dĺžka (pre počasie)
            $table->decimal('flight_hours', 4, 1); // Hodiny letu z Viedne
            $table->text('description');          // Popis destinácie
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
