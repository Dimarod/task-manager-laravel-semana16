<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// Al principio pensé que debía crear rutas como Route::get('/tasks/create', ...)
// para poder mostrar las vistas con el nuevo selector de categorías, pero resulta 
// que el método Route::resource() de Laravel genera automáticamente por debajo 
// las 7 rutas del CRUD completo. Es decir, esta única línea ya incluye internamente 
// las rutas 'tasks.create' y 'tasks.edit' que necesitamos para la actividad.
Route::resource('tasks', TaskController::class);

// Rutas adicionales para completar/reabrir tareas
Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])
    ->name('tasks.complete');
Route::patch('/tasks/{task}/pending', [TaskController::class, 'pending'])
    ->name('tasks.pending');
?>