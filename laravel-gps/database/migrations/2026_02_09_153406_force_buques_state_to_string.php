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
        // 1. Create new table with STRING type for estado (no enum constraint)
        Schema::create('buques_v3_string', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('estado')->default('activo'); // Changed from enum to string
            $table->timestamps();
        });

        // 2. Copy data from old table to new table
        // We select explicit columns to avoid issues
        DB::statement('INSERT INTO buques_v3_string (id, nombre, estado, created_at, updated_at) 
                       SELECT id, nombre, estado, created_at, updated_at FROM buques');

        // 3. Drop old table
        Schema::drop('buques');

        // 4. Rename new list to old name
        Schema::rename('buques_v3_string', 'buques');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert process if needed (back to enum)
        Schema::create('buques_v3_down', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('estado', ['activo', 'finalizado', 'inactivo'])->default('activo');
            $table->timestamps();
        });

        DB::statement("INSERT INTO buques_v3_down (id, nombre, estado, created_at, updated_at) 
                       SELECT id, nombre, estado, created_at, updated_at FROM buques");

        Schema::drop('buques');
        Schema::rename('buques_v3_down', 'buques');
    }
};
