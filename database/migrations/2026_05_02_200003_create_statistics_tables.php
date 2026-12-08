<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Návštevy portálu (bez ukladania IP adresy)
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('ip_hash', 64); // SHA-256 hash IP+salt (nie raw IP)
            $table->timestamp('visited_at');

            $table->index('visited_at');
        });

        // Záznamy vyhľadávaní (pre štatistiky preferencií)
        Schema::create('searches', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('month');          // Mesiac cestovania
            $table->unsignedSmallInteger('days');          // Počet dní
            $table->string('temperature_pref');            // hot / warm / pleasant / any
            $table->string('distance_pref');               // short / medium / any
            $table->json('types');                         // ["beach","mountains",...]
            $table->timestamp('created_at');
        });

        // Zaznamenané zobrazenia destinácie (pre štatistiku "čo ľudia hľadajú")
        Schema::create('destination_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->onDelete('cascade');
            $table->foreignId('search_id')->nullable()->constrained('searches')->onDelete('set null');
            $table->timestamp('viewed_at');

            $table->index('destination_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destination_views');
        Schema::dropIfExists('searches');
        Schema::dropIfExists('page_visits');
    }
};
