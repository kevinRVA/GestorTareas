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
        $table->string('Nombre');
        $table->text('Descripcion')->nullable();
        // Relaciones (Claves Foráneas)
        // Esto crea la columna project_id y la vincula a la tabla projects
        $table->foreignId('project_id')->constrained()->onDelete('cascade');
        // Esto crea user_id y la vincula a users (el asignado)
        // onDelete('set null') significa que si borras al usuario, la tarea queda sin asignar, pero no se borra.
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');

        $table->enum('status', ['todo', 'in_progress', 'done'])->default('todo');
        $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
        $table->date('due_date')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
