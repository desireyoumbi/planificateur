@extends('layouts.app')

@section('title', 'Nouvelle tâche')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="task-card">
                <h2 style="color: var(--lime-green); margin-bottom: 25px;">
                    <i class="fas fa-plus-circle me-2"></i> Nouvelle tâche
                </h2>

                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-8 mb-4">
                            <label for="title" class="form-label">Titre <span class="required">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}"
                                   placeholder="Ex: Faire les courses" required>
                            @error('title') <div class="invalid-feedback"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-4">
                            <label for="priority" class="form-label">
                                <i class="fas fa-flag me-1"></i> Priorité
                            </label>
                            <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror">
                                <option value="Basse" {{ old('priority') == 'Basse' ? 'selected' : '' }}>🟢 Basse</option>
                                <option value="Moyenne" {{ old('priority') == 'Moyenne' ? 'selected' : '' }}>🟠 Moyenne</option>
                                <option value="Importante" {{ old('priority') == 'Importante' ? 'selected' : '' }}>🔴 Importante</option>
                            </select>
                            @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4"
                                  placeholder="Décrivez votre tâche en détails...">{{ old('description') }}</textarea>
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
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                   id="due_date" name="due_date" value="{{ old('due_date') }}">
                            @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn-add flex-grow-1" style="padding: 12px; justify-content: center;">
                            <i class="fas fa-save me-2"></i> Créer la tâche
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
