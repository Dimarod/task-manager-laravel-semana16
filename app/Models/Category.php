<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Permito que el nombre de la categoría se pueda guardar o modificar masivamente.
    protected $fillable = ['name'];

    // Defino la relación inversa a la que hice en Task.php. 
    // Esto me servirá si en algún momento necesito buscar una categoría y ver todas las tareas que tiene asignadas.
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
?>