@extends('layouts.app')

@section('title', 'Ma To-Do List')

@section('content')
    <!-- Citation -->
    <div class="quote-card">
        <div class="d-flex align-items-start">
            <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
            <div>
                <p class="quote-text">"{{ $quote->content }}"</p>
                <div>
                    <span class="quote-author">— {{ $quote->author ?? 'Anonyme' }}</span>
                    <span class="quote-date">
                        <i class="far fa-calendar-alt me-1"></i>{{ now()->format('d/m/Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Task Card -->
    <div class="task-card">
        <div class="task-header">
            <h2>
                <i class="fas fa-tasks"></i>
                Mes tâches
                <span class="task-badge">{{ $tasks->total() }}</span>
            </h2>
            <div class="header-actions">
                <a href="{{ route('tasks.export.pdf') }}" class="btn-export">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
                <a href="{{ route('tasks.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i> Nouvelle tâche
                </a>
                <!-- Bouton de déconnexion ajouté ici -->
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-add" style="background-color: #ef4444; border-color: #ef4444;" title="Se déconnecter">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filters-section">
            <form action="{{ route('tasks.index') }}" method="GET">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label" style="font-size:0.85rem;">
                            <i class="fas fa-search me-1"></i> Recherche
                        </label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Titre ou description..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="font-size:0.85rem;">
                            <i class="fas fa-flag me-1"></i> Priorité
                        </label>
                        <select name="priority" class="form-select">
                            <option value="">Toutes</option>
                            <option value="Importante" {{ request('priority') == 'Importante' ? 'selected' : '' }}>🔴 Importante</option>
                            <option value="Moyenne" {{ request('priority') == 'Moyenne' ? 'selected' : '' }}>🟠 Moyenne</option>
                            <option value="Basse" {{ request('priority') == 'Basse' ? 'selected' : '' }}>🟢 Basse</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="font-size:0.85rem;">
                            <i class="fas fa-tag me-1"></i> Catégorie
                        </label>
                        <select name="category" class="form-select">
                            <option value="">Toutes</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="font-size:0.85rem;">
                            <i class="fas fa-circle me-1"></i> Statut
                        </label>
                        <select name="status" class="form-select">
                            <option value="">Tous</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En cours</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminées</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn-filter">
                                <i class="fas fa-filter me-1"></i> Filtrer
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Liste des tâches -->
        @forelse($tasks as $task)
            <div class="task-item priority-{{ $task->priority }}">
                <div class="task-content">
                    <div class="task-check">
                        <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-complete {{ $task->is_completed ? 'completed' : '' }}">
                                <i class="fas fa-{{ $task->is_completed ? 'check' : 'times' }}"></i>
                            </button>
                        </form>
                    </div>

                    <div class="task-info">
                        <div class="task-title {{ $task->is_completed ? 'completed' : '' }}">
                            {{ $task->title }}
                        </div>
                        
                        @if($task->description)
                            <div class="task-description {{ $task->is_completed ? 'completed' : '' }}">
                                {{ \Illuminate\Support\Str::limit($task->description, 100) }}
                            </div>
                        @endif

                        <div class="task-meta">
                            <span class="priority-tag {{ $task->priority }}">
                                <i class="fas {{ $task->priority_icon }}"></i>
                                {{ $task->priority_label }}
                            </span>

                            @if($task->category)
                                <span class="category-tag" style="border-left-color: {{ $task->category->color }};">
                                    <i class="fas fa-tag"></i>
                                    {{ $task->category->name }}
                                </span>
                            @endif

                            @if($task->due_date)
                                <span class="due-date 
                                    @if($task->due_date->isPast() && !$task->is_completed) overdue 
                                    @elseif($task->due_date->isToday()) today 
                                    @endif">
                                    <i class="far fa-calendar-check"></i>
                                    {{ $task->due_date->format('d/m/Y') }}
                                    @if($task->due_date->isPast() && !$task->is_completed)
                                        <span class="text-danger">(Retard)</span>
                                    @elseif($task->due_date->isToday())
                                        <span class="text-success">(Aujourd'hui)</span>
                                    @endif
                                </span>
                            @endif

                            <span>
                                <i class="far fa-clock"></i>
                                {{ $task->created_at->format('d/m/Y H:i') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="task-actions">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn-action" title="Modifier">
                        <i class="fas fa-pen"></i>
                    </a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-action delete" 
                                onclick="return confirm('Supprimer cette tâche ?')" title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <p>Aucune tâche trouvée</p>
                <a href="{{ route('tasks.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i> Créer ma première tâche
                </a>
            </div>
        @endforelse

        <!-- Pagination -->
        @if($tasks->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div style="color: var(--text-muted); font-size: 0.9rem;">
                    <i class="fas fa-info-circle me-1"></i>
                    {{ $tasks->firstItem() }} - {{ $tasks->lastItem() }} sur {{ $tasks->total() }}
                </div>
                {{ $tasks->links() }}
            </div>
        @endif
    </div>
@endsection