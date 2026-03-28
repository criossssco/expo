<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->dateTime('horario_inicio');
            $table->dateTime('horario_fim');
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['horario_inicio', 'horario_fim']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
