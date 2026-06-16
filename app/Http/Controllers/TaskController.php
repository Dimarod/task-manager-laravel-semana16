<?php
namespace App\Http\Controllers;

use App\Models\Task;
// Importamos el modelo Category
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Listar tareas (pendientes y completadas por separado)
    // MODIFICACIÓN: Agregué el parámetro (Request $request) para poder capturar lo que el usuario envíe desde la barra de búsqueda y el filtro.
    public function index(Request $request)
    {
        // Iniciamos una consulta base para poder encadenarle las condiciones de búsqueda y filtros.
        $query = Task::query();

        // Búsqueda. Si el usuario escribió algo, busco coincidencias en título o descripción.
        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->buscar . '%')
                  ->orWhere('description', 'like', '%' . $request->buscar . '%');
            });
        }

        // Filtro por Categoría. Si seleccionó una categoría en el select, aplico el filtro.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Aplicamos los scopes que ya traía el código base, pero ejecutándolos sobre mi variable $query (clonándola para no sobreescribirla) y así mantener los filtros aplicados.
        $pendingTasks = (clone $query)->pending()->orderBy('due_date')->get();
        $completedTasks = (clone $query)->completed()->orderBy('updated_at', 'desc')->get();
        
        // Traemos todas las categorías para llenar el <select> del filtro en la vista.
        $categorias = Category::all();

        // Contador de tareas. Calculo los totales usando las colecciones que acabo de obtener.
        $total = $pendingTasks->count() + $completedTasks->count();
        $pendientes = $pendingTasks->count();
        $completadas = $completedTasks->count();
        
        // Agregamos las nuevas variables al compact para que la vista las pueda renderizar.
        return view('tasks.index', compact('pendingTasks', 'completedTasks', 'categorias', 'total', 'pendientes', 'completadas'));
    }
    
    // Mostramos formulario de creación
    public function create()
    {
        // Traemos las categorías para que el usuario pueda seleccionar una al momento de crear la tarea.
        $categorias = Category::all();

        // Paso la variable a la vista mediante compact.
        return view('tasks.create', compact('categorias'));
    }
    
    // Guardar nueva tarea
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Se añade un required al category_id y verifico que realmente exista en la tabla categories
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date|after_or_equal:today',
            'priority' => 'required|in:alta,media,baja'
        ]);
        
        Task::create($validated);
        
        return redirect()->route('tasks.index')
                         ->with('success', 'Tarea creada exitosamente');
    }
    
    // Mostrar detalles de una tarea
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }
    
    // Mostrar formulario de edición
    public function edit(Task $task)
    {
        // Al igual que en el método create, necesito enviarle las categorías al formulario para que pueda cambiar la categoría si así lo desea.
        $categorias = Category::all();

        // Agregué la variable de categorías al compact.
        return view('tasks.edit', compact('task', 'categorias'));
    }
    
    // Actualizar tarea
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            // Validación de la categoría al actualizar los datos
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:alta,media,baja'
        ]);
        
        $task->update($validated);
        
        return redirect()->route('tasks.index')
                         ->with('success', 'Tarea actualizada');
    }
    
    // Marcar tarea como completada
    public function complete(Task $task)
    {
        $task->update(['is_completed' => true]);
        
        return redirect()->route('tasks.index')
                         ->with('success', '¡Tarea completada!');
    }
    
    // Marcar tarea como pendiente (desmarcar)
    public function pending(Task $task)
    {
        $task->update(['is_completed' => false]);
        
        return redirect()->route('tasks.index')
                         ->with('success', 'Tarea marcada como pendiente');
    }
    
    // Eliminar tarea
    public function destroy(Task $task)
    {
        $task->delete();
        
        return redirect()->route('tasks.index')
                         ->with('success', 'Tarea eliminada');
    }
}
?>