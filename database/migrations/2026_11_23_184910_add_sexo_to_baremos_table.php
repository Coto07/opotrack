<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('baremos', function (Blueprint $table) {
            //Cada tramo del baremo es para hombres o mujeres
            $table->enum('sexo', ['hombre', 'mujer'])->after('prueba_fisica_id');
        });
    }


    public function down(): void
    {
        Schema::table('baremos', function (Blueprint $table) {
            $table->dropColumn('sexo');
        });
    }
};
