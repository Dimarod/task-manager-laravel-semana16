<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Importo el modelo Category para poder usarlo en la relación
use App\Models\Category; 

class Task extends Model
{
    protected $fillable = [
        // Se agrega 'category_id' al arreglo fillable para permitir la asignación masiva
        // al momento de guardar o actualizar la tarea desde el formulario.
        'category_id',
        'title',
        'description',
        'is_completed',
        'due_date',
        'priority'
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'due_date' => 'date'
    ];

    // Se define la relación de pertenencia (belongsTo) con el modelo Category.
    // Esto me permite acceder a los datos de la categoría directamente desde la tarea 
    // (por ejemplo, usando $task->category->name en las vistas).
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scope para tareas pendientes
    public function scopePending($query)
    {
        return $query->where('is_completed', false);
    }

    // Scope para tareas completadas
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }
}
?>