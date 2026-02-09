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
        // 1. Create new table with desired schema/constraints
        Schema::create('buques_v2', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            // Redefine the enum with 'finalizado' included
            $table->enum('estado', ['activo', 'finalizado', 'inactivo'])->default('activo');
            $table->timestamps();
        });

        // 2. Copy data from old table to new table
        // We select explicit columns to avoid issues
        DB::statement('INSERT INTO buques_v2 (id, nombre, estado, created_at, updated_at) 
                       SELECT id, nombre, estado, created_at, updated_at FROM buques');

        // 3. Drop old table
        Schema::drop('buques');

        // 4. Rename new list to old name
        Schema::rename('buques_v2', 'buques');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert process
        Schema::create('buques_temp_down', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();
        });

        // Map 'finalizado' back to something valid (e.g. 'inactivo') to satisfy the old constraint
        DB::statement("INSERT INTO buques_temp_down (id, nombre, estado, created_at, updated_at) 
                       SELECT id, nombre, 
                       CASE WHEN estado = 'finalizado' THEN 'inactivo' ELSE estado END, 
                       created_at, updated_at FROM buques");

        Schema::drop('buques');
        Schema::rename('buques_temp_down', 'buques');
    }
};
