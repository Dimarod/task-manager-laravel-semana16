<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
// AÑADIDO: Importo el modelo Category para poder insertar datos
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // AÑADIDO: Creo un arreglo con las categorías básicas que quiero que tenga mi sistema por defecto.
        $categorias = ['Trabajo', 'Estudio', 'Hogar', 'Personal', 'Urgente'];

        // Recorro el arreglo y voy creando un registro en la base de datos por cada una.
        foreach ($categorias as $categoria) {
            Category::create([
                'name' => $categoria
            ]);
        }
    }
}
?>