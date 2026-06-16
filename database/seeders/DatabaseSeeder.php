<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // AÑADIDO: Le indico a Laravel que cuando yo mande a "sembrar" la base de datos, 
        // debe ejecutar mi CategorySeeder para que el profesor tenga datos con qué probar.
        $this->call([
            CategorySeeder::class,
        ]);
    }
}
?>