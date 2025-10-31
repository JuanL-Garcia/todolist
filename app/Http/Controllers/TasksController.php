<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class TasksController extends Controller
{
    /**
     * Muestra la lista de tareas.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user(); // Obtener el usuario autenticado

        // Obtener las tareas según su estado
        $newTasks = Task::where('user_id', $user->id)
                        ->where('completed', 0)
                        ->get();

        $inProgressTasks = Task::where('user_id', $user->id)
                            ->where('completed', 1)
                            ->get();

        $completedTasks = Task::where('user_id', $user->id)
                            ->where('completed', 2)
                            ->get();

        return view('dashboard', [
            'newTasks' => $newTasks,
            'inProgressTasks' => $inProgressTasks,
            'completedTasks' => $completedTasks,
        ]);
    }

    /**
     * Almacena una nueva tarea en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validar los datos de entrada
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'dueDate'     => 'required|date',
            'status'      => 'required|in:0,1,2',
        ]);

        // Crear la tarea
        try {
            Task::create([
                'user_id'     => Auth::id(), // Asigna al usuario autenticado
                'title'       => $request->title,
                'description' => $request->description,
                'completed'   => $request->status, // Por defecto, la tarea no está completada
                'due_date'    => $request->dueDate,
            ]);

            return response()->json(['success' => true, 'message' => 'Tarea creada exitosamente.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al crear la tarea: ' . $e->getMessage()], 500);
        }
    }


    /**
     * Actualiza la tarea en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        
        $task = Task::findOrFail($id);
        // Verificar que el usuario sea el propietario de la tarea
        if ($task->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para actualizar esta tarea.']);
        }

        // Validar los datos de entrada
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'dueDate'     => 'required|date',
            'status'      => 'required|in:0,1,2',
        ]);

        // Actualizar la tarea
        try {
            $task->update([
                'title'       => $request->title,
                'description' => $request->description,
                'completed'   => $request->status,
                'due_date'    => $request->dueDate,
            ]);
            return response()->json(['success' => true, 'message' => 'Tarea actualizada exitosamente.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar la tarea: ' . $e->getMessage()], 500);
        }
        
    }

    /**
     * Elimina una tarea de la base de datos.
     *
     * @param  Task  $task
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Task $task)
    {
        // Verificar que el usuario sea el propietario de la tarea
        if ($task->user_id !== Auth::id()) {
            return redirect()->route('tasks.index')->with('error', 'No tienes permiso para eliminar esta tarea.');
        }

        // Eliminar la tarea
        try {
            $task->delete();

            return response()->json(['success' => true, 'message' => 'Tarea eliminada exitosamente.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al eliminar la tarea: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Marca una tarea como completada.
     *
     * @param  Task  $task
     * @return \Illuminate\Http\RedirectResponse
     */
    public function complete(Task $task)
    {
        // Verificar que el usuario sea el propietario de la tarea
        if ($task->user_id !== Auth::id()) {
            return redirect()->route('tasks.index')->with('error', 'No tienes permiso para completar esta tarea.');
        }

        // Marcar la tarea como completada
        $task->update(['completed' => true]);

        return redirect()->route('dashboard')->with('success', 'Tarea completada exitosamente.');
    }
}
