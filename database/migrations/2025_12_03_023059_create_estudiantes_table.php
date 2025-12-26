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

        Schema::create('estudiantes', function (Blueprint $table) {
            
            $table->id('idestudiante');
            $table->string('codigoestudiante')->unique();
            $table->string('nombre');
            $table->string('telefono')->nullable();
            $table->string('Dni')->nullable();
        });
    }



    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
