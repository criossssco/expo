<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->string('categoria', 100);
            $table->text('descricao')->nullable();
            $table->timestamps();

            $table->index('categoria');
            $table->index(['lat', 'lng']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
