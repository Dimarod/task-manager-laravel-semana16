<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager - Mis Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-4">
        
        <div class="alert alert-info text-center fw-bold shadow-sm mb-4">
            Total: {{ $total }} tareas | Pendientes: {{ $pendientes }} | Completadas: {{ $completadas }}
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h2 class="mb-0">
                            <i class="fas fa-tasks"></i> Mi Gestor de Tareas
                        </h2>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="card mb-4 bg-light shadow-sm">
                            <div class="card-body py-2">
                                <form action="{{ route('tasks.index') }}" method="GET" class="row g-2 align-items-center">
                                    <div class="col-md-5">
                                        <input type="text" name="buscar" class="form-control" placeholder="Buscar por título o descripción..." value="{{ request('buscar') }}">
                                    </div>
                                    <div class="col-md-5">
                                        <select name="category_id" class="form-select">
                                            <option value="">Todas las categorías</option>
                                            @foreach($categorias as $cat)
                                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Filtrar</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mb-4">
                            <a href="{{ route('tasks.create') }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> Nueva Tarea
                            </a>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header bg-warning">
                                <h4 class="mb-0">
                                    <i class="fas fa-clock"></i> Pendientes ({{ $pendingTasks->count() }})
                                </h4>
                            </div>
                            <div class="card-body">
                                @forelse($pendingTasks as $task)
                                    <div class="card mb-2 {{ ($task->due_date && $task->due_date < now()->startOfDay()) ? 'border-danger' : '' }}">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-6">
                                                    <h5 class="mb-1">
                                                        {{ $task->title }}
                                                        <span class="badge bg-info text-dark ms-2">{{ $task->category->name ?? 'Sin categoría' }}</span>
                                                    </h5>
                                                    <small class="text-muted">
                                                        <i class="fas fa-calendar"></i>
                                                        Vence: {{ $task->due_date ? $task->due_date->format('d/m/Y') : 'Sin fecha' }}
                                                        |
                                                        <i class="fas fa-flag"></i>
                                                        Prioridad:
                                                        <span class="badge bg-{{ $task->priority == 'alta' ? 'danger' : ($task->priority == 'media' ? 'warning' : 'secondary') }}">
                                                            {{ ucfirst($task->priority) }}
                                                        </span>
                                                    </small>
                                                    
                                                    @if($task->due_date && $task->due_date < now()->startOfDay())
                                                        <div class="text-danger fw-bold mt-1" style="font-size: 0.85rem;">
                                                            <i class="fas fa-exclamation-triangle"></i> ¡ATENCIÓN: Tarea vencida!
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="col-md-6 text-end">
                                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-info btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('tasks.complete', $task) }}" method="POST" style="display:inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-success btn-sm">
                                                            <i class="fas fa-check"></i> Completar
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta tarea?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted">
                                        <i class="fas fa-check-circle fa-2x"></i>
                                        <p>¡No hay tareas pendientes!</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h4 class="mb-0">
                                    <i class="fas fa-check-circle"></i> Completadas ({{ $completedTasks->count() }})
                                </h4>
                            </div>
                            <div class="card-body">
                                @forelse($completedTasks as $task)
                                    <div class="card mb-2 bg-light">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <h5 class="mb-1 text-decoration-line-through text-muted">
                                                        {{ $task->title }}
                                                        <span class="badge bg-secondary ms-2">{{ $task->category->name ?? 'Sin categoría' }}</span>
                                                    </h5>
                                                    <small class="text-muted">
                                                        Completada: {{ $task->updated_at->format('d/m/Y H:i') }}
                                                    </small>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <form action="{{ route('tasks.pending', $task) }}" method="POST" style="display:inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-secondary btn-sm">
                                                            <i class="fas fa-undo"></i> Reabrir
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted">
                                        <p>No hay tareas completadas aún</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>