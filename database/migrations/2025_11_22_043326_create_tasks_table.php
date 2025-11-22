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
    Schema::create('tasks', function (Blueprint $table) {
        $table->id(); // Dejamos id interno de Laravel
        
        $table->string('nombreTarea');
        $table->text('descripcion')->nullable();
        
        // Relaciones con nombres personalizados
        // 1. proyectoId apunta a la tabla 'projects'
        $table->foreignId('proyectoId')->constrained('projects')->onDelete('cascade');
        
        // 2. asignadoA apunta a la tabla 'users'
        $table->foreignId('asignadoA')->nullable()->constrained('users')->onDelete('set null');

        // Enums tal cual la BD
        $table->enum('estado', ['Por Hacer', 'En Progreso', 'En Revisión', 'Hecho'])->default('Por Hacer');
        $table->enum('prioridad', ['Baja', 'Media', 'Alta', 'Urgente'])->default('Media');
        $table->date('fechaLimite')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
