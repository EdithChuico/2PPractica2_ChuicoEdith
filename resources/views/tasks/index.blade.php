@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">
                <i class="bi bi-check2-square me-2"></i>Mis Tareas
            </h2>
            <p class="text-muted mb-0">Desarrollo Web, Edith Chuico</p>
        </div>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Crear Tarea
        </a>
    </div>
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-secondary text-uppercase small fw-bold">Tarea</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold">Descripción</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold">Vence</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold">Estado</th>
                            <th class="pe-4 py-3 text-secondary text-uppercase small fw-bold text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                {{ $task->title }}
                            </td>
                            <td class="text-muted text-truncate" style="max-width: 200px;">
                                {{ $task->description ?? 'Sin descripción' }}
                            </td>
                            <td>
                                @if($task->due_date)
                                    <div class="d-flex align-items-center text-secondary">
                                        <i class="bi bi-calendar-event me-2"></i>
                                        {{ $task->due_date->format('d M, Y') }}
                                    </div>
                                @else
                                    <span class="text-muted small">No definida</span>
                                @endif
                            </td>
                            <td>
                                @if($task->is_done)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle-fill me-1"></i> Completada
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning text-dark rounded-pill px-3 py-2 border border-warning">
                                        <i class="bi bi-clock-fill me-1"></i> Pendiente
                                    </span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <div class="btn-group gap-2">
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-primary btn-sm rounded-2" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas borrar esta tarea?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-2" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-clipboard-check display-1 text-muted opacity-25"></i>
                                    <h4 class="mt-3 text-muted">¡Todo limpio!</h4>
                                    <p class="text-secondary">No tienes tareas pendientes por ahora.</p>
                                    <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-outline-primary mt-2">
                                        Crear la primera
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection