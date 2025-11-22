<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // GET: Ver todos los proyectos
    public function index()
    {
        return response()->json(Project::all());
    }

    // POST: Crear un proyecto
    public function store(Request $request)
    {
        $request->validate([
            'nombreProyecto' => 'required|string|max:255',
            'descripcion'    => 'nullable|string',
            'fechaInicio'    => 'nullable|date',
            'fechaFin'       => 'nullable|date',
            'estado'         => 'in:Pendiente,En Progreso,Completado,Cancelado'
        ]);

        $project = Project::create($request->all());

        return response()->json([
            'message' => 'Proyecto creado con éxito',
            'project' => $project
        ], 201);
    }

    // GET: Ver un proyecto específico (incluyendo sus tareas)
    public function show($id)
    {
        // Usamos 'with' para traer las tareas asociadas a este proyecto
        $project = Project::with('tasks')->find($id);

        if (!$project) {
            return response()->json(['message' => 'Proyecto no encontrado'], 404);
        }

        return response()->json($project);
    }

    // PATCH/PUT: Actualizar proyecto
    public function update(Request $request, $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json(['message' => 'Proyecto no encontrado'], 404);
        }

        $request->validate([
            'nombreProyecto' => 'sometimes|required|string|max:255',
            'descripcion'    => 'nullable|string',
            'fechaInicio'    => 'nullable|date',
            'fechaFin'       => 'nullable|date',
            'estado'         => 'sometimes|in:Pendiente,En Progreso,Completado,Cancelado'
        ]);

        $project->update($request->all());

        return response()->json([
            'message' => 'Proyecto actualizado',
            'project' => $project
        ]);
    }

    // DELETE: Eliminar proyecto
    public function destroy($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json(['message' => 'Proyecto no encontrado'], 404);
        }

        // Al borrar el proyecto, se borran sus tareas automáticamente (por el onDelete cascade de la BD)
        $project->delete();

        return response()->json(['message' => 'Proyecto eliminado']);
    }
}
