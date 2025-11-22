<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['nombreProyecto', 'descripcion', 'fechaInicio', 'fechaFin', 'estado'];

    public function tasks()
    {
        // hasMany(Modelo, 'llave_foranea', 'llave_local')
        return $this->hasMany(Task::class, 'proyectoId', 'id');
    }
}
