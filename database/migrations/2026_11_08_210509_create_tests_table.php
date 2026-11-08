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
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tema_id')->nullable()->constrained('temas')->nullOnDelete();
            $table->enum('tipo', ['tema', 'simulacro', 'repaso']);
            $table->unsignedSmallInteger('aciertos')->default(0);
            $table->unsignedSmallInteger('fallos')->default(0);
            $table->unsignedSmallInteger('en_blanco')->default(0);
            $table->decimal('nota', 5, 2)->nullable();
            $table->unsignedInteger('tiempo_segundos')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};
