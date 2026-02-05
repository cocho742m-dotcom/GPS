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
        Schema::create('estadisticas_diarias', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->unique();
            $table->integer('vehiculos_dentro')->default(0);
            $table->integer('total_movimientos')->default(0);
            $table->string('movimiento_frecuente')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estadisticas_diarias');
    }
};
