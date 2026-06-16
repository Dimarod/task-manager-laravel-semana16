<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Tarea</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-dark d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-eye"></i> Detalle de la Tarea</h4>
                        <span class="badge bg-{{ $task->is_completed ? 'success' : 'warning' }}">
                            {{ $task->is_completed ? 'Completada' : 'Pendiente' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <h2 class="card-title">{{ $task->title }}</h2>
                        
                        <h6 class="text-muted mb-4">
                            <i class="fas fa-tag"></i> Categoría: <span class="badge bg-secondary">{{ $task->category->name ?? 'Sin categoría' }}</span>
                        </h6>

                        <div class="mb-4">
                            <h5>Descripción:</h5>
                            <p class="card-text border p-3 bg-light rounded">
                                {{ $task->description ?: 'No hay descripción detallada para esta tarea.' }}
                            </p>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <strong><i class="fas fa-flag"></i> Prioridad:</strong><br>
                                {{ ucfirst($task->priority) }}
                            </div>
                            <div class="col-md-6">
                                <strong><i class="fas fa-calendar-alt"></i> Fecha de Vencimiento:</strong><br>
                                {{ $task->due_date ? $task->due_date->format('d/m/Y') : 'Sin asignar' }}
                            </div>
                        </div>

                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver a la lista
                            </a>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Editar Tarea
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>