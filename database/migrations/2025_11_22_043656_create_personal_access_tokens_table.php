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
        $table->id();
        $table->string('nombreTarea'); // <--- Así lo espera tu código
        $table->text('descripcion')->nullable();

        // Nombres de foráneas en español
        $table->foreignId('proyectoId')->constrained('projects')->onDelete('cascade');
        $table->foreignId('asignadoA')->nullable()->constrained('users')->onDelete('set null');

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
        Schema::dropIfExists('personal_access_tokens');
    }
};
