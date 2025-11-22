<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        // Trae las relaciones
        $tasks = Task::with(['project', 'user'])->get();
        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        // Validamos usando los nombres en español
        $request->validate([
            'nombreTarea' => 'required|string',
            'proyectoId' => 'required|exists:projects,id',
            'asignadoA' => 'nullable|exists:users,id',
            'prioridad' => 'in:Baja,Media,Alta,Urgente',
            'estado' => 'in:Por Hacer,En Progreso,En Revisión,Hecho'
        ]);

        $task = Task::create($request->all());

        return response()->json([
            'message' => 'Tarea creada con éxito',
            'task' => $task
        ], 201);
    }

    public function show($id)
    {
        $task = Task::with(['project', 'user'])->find($id);

        if (!$task) {
            return response()->json(['message' => 'No encontrada'], 404);
        }

        return response()->json($task);
    }

    public function update(Request $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'No encontrada'], 404);
        }
        $request->validate([
            'nombreTarea' => 'sometimes|required|string',
            'proyectoId'  => 'sometimes|required|exists:projects,id',
            'asignadoA'   => 'nullable|exists:users,id',
            'prioridad'   => 'sometimes|in:Baja,Media,Alta,Urgente',
            'estado'      => 'sometimes|in:Por Hacer,En Progreso,En Revisión,Hecho'
        ]);

        $task->update($request->all());

        return response()->json([
            'message' => 'Tarea actualizada',
            'task' => $task
        ]);
    }

    public function destroy($id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json(['message' => 'No encontrada'], 404);

        $task->delete();
        return response()->json(['message' => 'Tarea eliminada']);
    }
}
