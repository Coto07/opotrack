<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('baremos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prueba_fisica_id')->constrained('pruebas_fisicas')->cascadeOnDelete();
            $table->decimal('marca_min', 8, 2);
            $table->decimal('marca_max', 8, 2);
            $table->decimal('puntuacion', 4, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('baremos');
    }
};
