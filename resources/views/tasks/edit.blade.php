@extends('layouts.app')

@section('title', 'Modifier la tâche')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="task-card">
                <h2 style="color: var(--dark-orange); margin-bottom: 25px;">
                    <i class="fas fa-pen me-2"></i> Modifier la tâche
                </h2>

                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-8 mb-4">
                            <label for="title" class="form-label">Titre <span class="required">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $task->title) }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-4">
                            <label for="priority" class="form-label">
                                <i class="fas fa-flag me-1"></i> Priorité
                            </label>
                            <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror">
                                <option value="Basse" {{ old('priority', $task->priority) == 'Basse' ? 'selected' : '' }}>🟢 Basse</option>
                                <option value="Moyenne" {{ old('priority', $task->priority) == 'Moyenne' ? 'selected' : '' }}>🟠 Moyenne</option>
                                <option value="Importante" {{ old('priority', $task->priority) == 'Importante' ? 'selected' : '' }}>🔴 Importante</option>
                            </select>
                            @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4">{{ old('description', $task->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="category_id" class="form-label">
                                <i class="fas fa-tag me-1"></i> Catégorie
                            </label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Sans catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ old('category_id', $task->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="due_date" class="form-label">
                                <i class="far fa-calendar-alt me-1"></i> Date d'échéance
                            </label>
                            <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                   id="due_date" name="due_date" 
                                   value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
                            @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn-add flex-grow-1" 
                                style="padding: 12px; justify-content: center; background: var(--dark-orange); box-shadow: 0 4px 15px rgba(232, 93, 4, 0.3);">
                            <i class="fas fa-save me-2"></i> Mettre à jour
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Annuler
                        </a>
                    </div>
                </form>

                <!-- Infos supplémentaires -->
                <div class="mt-4 pt-3" style="border-top: 1px solid rgba(168, 230, 0, 0.1);">
                    <div class="row text-muted" style="font-size: 0.85rem;">
                        <div class="col-md-6">
                            <i class="far fa-clock me-1"></i>
                            Créée le : {{ $task->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div class="col-md-6 text-md-end">
                            <i class="fas fa-{{ $task->is_completed ? 'check-circle' : 'circle' }} me-1" 
                               style="color: {{ $task->is_completed ? 'var(--lime-green)' : 'var(--text-muted)' }};">
                            </i>
                            Statut : {{ $task->is_completed ? '✅ Terminée' : '🔄 En cours' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
