<!-- resources/views/meetings/index.blade.php -->
@extends('layouts.app')

@section('title', 'Mes réunions')

@section('content')
    <!-- ==========================================
    CITATION DU JOUR
    ========================================== -->
    <div class="quote-card">
        <div class="d-flex align-items-start">
            <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
            <div>
                <p class="quote-text">"{{ $quote->content }}"</p>
                <div>
                    <span class="quote-author">— {{ $quote->author ?? 'Proverbe africain' }}</span>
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

    <!-- Meetings Card -->
    <div class="task-card">
        <div class="task-header">
            <h2>
                <i class="fas fa-calendar-check"></i>
                Mes réunions
                <span class="task-badge">{{ count($meetings) }}</span>
            </h2>
            <div class="header-actions">
                <a href="{{ route('meetings.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i> Nouvelle réunion
                </a>
            </div>
        </div>

        <!-- Filtres pour afficher/masquer les désactivées -->
        <div class="filters-section" style="margin-bottom: 15px;">
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn-filter" id="showAll" style="flex: 1; text-align: center; background: var(--lime-green); color: var(--deepseek-blue);">
                    <i class="fas fa-list"></i> Toutes
                </button>
                <button class="btn-filter" id="showActive" style="flex: 1; text-align: center; background: rgba(168, 230, 0, 0.15); color: var(--text-muted);">
                    <i class="fas fa-check-circle"></i> Actives
                </button>
                <button class="btn-filter" id="showInactive" style="flex: 1; text-align: center; background: rgba(232, 93, 4, 0.15); color: var(--dark-orange);">
                    <i class="fas fa-pause-circle"></i> Désactivées
                </button>
            </div>
        </div>

        <!-- Liste des réunions -->
        @forelse($meetings as $meeting)
            <div class="task-item {{ !$meeting->is_active ? 'inactive-meeting' : '' }}" 
                 style="border-left-color: {{ $meeting->is_urgent && $meeting->is_active ? '#e85d04' : ($meeting->is_active ? 'var(--lime-green)' : '#666') }};">
                <div class="task-content">
                    <div class="task-info" style="flex: 1;">
                        <div class="task-title">
                            {{ $meeting->title }}
                            @if(!$meeting->is_active)
                                <span class="badge" style="background: #666; color: white; font-size: 0.7rem; padding: 2px 10px; border-radius: 50px;">
                                    <i class="fas fa-pause-circle me-1"></i> Désactivée
                                </span>
                            @endif
                        </div>

                        @if($meeting->description)
                            <div class="task-description">{{ $meeting->description }}</div>
                        @endif

                        <div class="task-meta" style="flex-wrap: wrap; gap: 8px;">
                            <span class="category-tag" style="background: rgba(168, 230, 0, 0.15); color: var(--lime-green);">
                                <i class="fas fa-sync-alt"></i>
                                {{ $meeting->pattern_label }}
                            </span>

                            <span class="category-tag" style="background: rgba(244, 162, 97, 0.15); color: #f4a261;">
                                <i class="far fa-clock"></i>
                                {{ $meeting->time->format('H:i') }}
                            </span>

                            <span class="category-tag" style="background: rgba(232, 93, 4, 0.15); color: #e85d04;">
                                <i class="fas fa-money-bill-wave"></i>
                                {{ $meeting->formatted_contribution }}
                            </span>

                            @if($meeting->is_active && $meeting->next_date)
                                <span class="category-tag" style="background: rgba(168, 230, 0, 0.1); color: var(--text-muted);">
                                    <i class="fas fa-calendar-alt"></i>
                                    Prochaine : {{ $meeting->next_date->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="category-tag" style="background: rgba(138, 155, 181, 0.1); color: var(--text-muted);">
                                    <i class="fas fa-calendar-times"></i>
                                    Désactivée
                                </span>
                            @endif

                            @if($meeting->is_active && $meeting->days_remaining !== null)
                                <span class="category-tag" style="background: {{ $meeting->is_urgent ? 'rgba(232, 93, 4, 0.2)' : 'rgba(168, 230, 0, 0.1)' }}; color: {{ $meeting->is_urgent ? '#e85d04' : 'var(--text-muted)' }};">
                                    <i class="fas fa-hourglass-half"></i>
                                    {{ $meeting->days_remaining }} jour{{ $meeting->days_remaining > 1 ? 's' : '' }} restant{{ $meeting->days_remaining > 1 ? 's' : '' }}
                                </span>
                            @endif

                            @if($meeting->is_active && $meeting->is_urgent)
                                <span class="badge" style="background: #e85d04; color: white; font-size: 0.7rem; padding: 4px 12px; border-radius: 50px; animation: pulse 1.5s ease-in-out infinite;">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    URGENT !
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="task-actions">
                        <form action="{{ route('meetings.toggle', $meeting) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-action" title="{{ $meeting->is_active ? 'Désactiver' : 'Activer' }}"
                                    style="{{ !$meeting->is_active ? 'background: rgba(168, 230, 0, 0.2); color: var(--lime-green);' : '' }}">
                                <i class="fas fa-{{ $meeting->is_active ? 'pause' : 'play' }}"></i>
                            </button>
                        </form>
                        <a href="{{ route('meetings.edit', $meeting) }}" class="btn-action" title="Modifier">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-action delete" 
                                    onclick="return confirm('Supprimer cette réunion ?')" title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <p>Aucune réunion programmée</p>
                <a href="{{ route('meetings.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i> Créer ma première réunion
                </a>
            </div>
        @endforelse
    </div>

    <style>
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.05); }
        }

        .inactive-meeting {
            opacity: 0.6;
            background: rgba(13, 27, 42, 0.2);
        }

        .inactive-meeting:hover {
            opacity: 0.9;
        }

        .filters-section .btn-filter {
            transition: all 0.3s ease;
            padding: 6px 12px;
            border-radius: 50px;
            border: none;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }

        .filters-section .btn-filter.active {
            background: var(--lime-green);
            color: var(--deepseek-blue);
        }

        .filters-section .btn-filter:not(.active):hover {
            opacity: 0.8;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filters-section .btn-filter');
            const meetings = document.querySelectorAll('.task-item');

            filterButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    filterButtons.forEach(function(b) {
                        b.classList.remove('active');
                        b.style.background = '';
                        b.style.color = '';
                    });

                    this.classList.add('active');

                    const filter = this.id;

                    meetings.forEach(function(meeting) {
                        const isInactive = meeting.classList.contains('inactive-meeting');

                        if (filter === 'showAll') {
                            meeting.style.display = '';
                        } else if (filter === 'showActive') {
                            meeting.style.display = isInactive ? 'none' : '';
                        } else if (filter === 'showInactive') {
                            meeting.style.display = isInactive ? '' : 'none';
                        }

                        if (filter === 'showAll') {
                            document.getElementById('showAll').style.background = 'var(--lime-green)';
                            document.getElementById('showAll').style.color = 'var(--deepseek-blue)';
                            document.getElementById('showActive').style.background = 'rgba(168, 230, 0, 0.15)';
                            document.getElementById('showActive').style.color = 'var(--text-muted)';
                            document.getElementById('showInactive').style.background = 'rgba(232, 93, 4, 0.15)';
                            document.getElementById('showInactive').style.color = 'var(--dark-orange)';
                        } else if (filter === 'showActive') {
                            document.getElementById('showAll').style.background = 'rgba(168, 230, 0, 0.15)';
                            document.getElementById('showAll').style.color = 'var(--text-muted)';
                            document.getElementById('showActive').style.background = 'var(--lime-green)';
                            document.getElementById('showActive').style.color = 'var(--deepseek-blue)';
                            document.getElementById('showInactive').style.background = 'rgba(232, 93, 4, 0.15)';
                            document.getElementById('showInactive').style.color = 'var(--dark-orange)';
                        } else if (filter === 'showInactive') {
                            document.getElementById('showAll').style.background = 'rgba(168, 230, 0, 0.15)';
                            document.getElementById('showAll').style.color = 'var(--text-muted)';
                            document.getElementById('showActive').style.background = 'rgba(168, 230, 0, 0.15)';
                            document.getElementById('showActive').style.color = 'var(--text-muted)';
                            document.getElementById('showInactive').style.background = 'var(--dark-orange)';
                            document.getElementById('showInactive').style.color = 'white';
                        }
                    });
                });
            });

            document.getElementById('showAll').click();
        });
    </script>
@endsection
