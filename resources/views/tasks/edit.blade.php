@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">
                <i class="bi bi-pencil-square me-2"></i>Editar Tarea
            </h2>
            <p class="text-muted mb-0">Modificando la tarea ID: #{{ $task->id }}</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Volver
        </a>
    </div>

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('tasks.update', $task) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary small text-uppercase">
                        <i class="bi bi-type-h1 me-1"></i> Título
                    </label>
                    <input type="text" name="title" class="form-control form-control-lg bg-light border-0" value="{{ $task->title }}" required placeholder="Ej: Comprar comida">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary small text-uppercase">
                        <i class="bi bi-file-text me-1"></i> Descripción
                    </label>
                    <textarea name="description" class="form-control bg-light border-0" rows="4" placeholder="Detalles de la tarea...">{{ $task->description }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold text-secondary small text-uppercase">
                            <i class="bi bi-calendar-event me-1"></i> Fecha Límite
                        </label>
                        <input type="date" name="due_date" class="form-control bg-light border-0" value="{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold text-secondary small text-uppercase">
                            <i class="bi bi-check-circle me-1"></i> Estado
                        </label>
                        <div class="form-check p-2 bg-light rounded-3 border border-light d-flex align-items-center">
                            <input type="checkbox" name="is_done" class="form-check-input me-4 fs-6" id="check" value="1" {{ $task->is_done ? 'checked' : '' }} style="cursor: pointer;">
                            <label class="form-check-label text-dark fw-bold cursor-pointer" for="check" style="cursor: pointer;">
                                ¿Marcar como completada?
                            </label>
                        </div>
                    </div>
                </div>

                <hr class="my-4 text-muted opacity-25">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('tasks.index') }}" class="btn btn-light rounded-pill px-4 text-secondary">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-save me-1"></i> Guardar Cambios
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection