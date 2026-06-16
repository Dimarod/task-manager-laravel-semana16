<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // AÑADIDO: Para cumplir con el punto 1 de la rúbrica (Agregar Categorías), 
            // necesito relacionar cada tarea con una categoría. Por eso agrego este campo 
            // 'category_id' que actúa como llave foránea (Foreign Key) apuntando a la tabla 'categories'.
            // Le pongo 'cascade' para que si borro una categoría, se borren sus tareas automáticamente.
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->date('due_date')->nullable();
            $table->string('priority')->default('media'); // alta, media, baja
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
?>