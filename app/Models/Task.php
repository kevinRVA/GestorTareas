<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    // Definimos los campos que se pueden llenar masivamente (nombres en español)
    protected $fillable = [
        'nombreTarea', 
        'descripcion', 
        'proyectoId', 
        'asignadoA', 
        'estado', 
        'prioridad', 
        'fechaLimite'
    ];

    public function project()
    {
        // belongsTo(Modelo, 'mi_columna_foranea')
        return $this->belongsTo(Project::class, 'proyectoId');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'asignadoA');
    }
}

