@extends('layouts.app')

@section('title', 'Modifier la réunion')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="task-card">
                <h2 style="color: var(--dark-orange); margin-bottom: 25px;">
                    <i class="fas fa-edit me-2"></i> Modifier la réunion
                </h2>

                <form action="{{ route('meetings.update', $meeting) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label for="title" class="form-label">Titre <span class="required">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $meeting->title) }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description', $meeting->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="day_of_week" class="form-label">
                                <i class="fas fa-calendar-day me-1"></i> Jour
                            </label>
                            <select name="day_of_week" id="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror" required>
                                <option value="Lundi" {{ old('day_of_week', $meeting->day_of_week) == 'Lundi' ? 'selected' : '' }}>Lundi</option>
                                <option value="Mardi" {{ old('day_of_week', $meeting->day_of_week) == 'Mardi' ? 'selected' : '' }}>Mardi</option>
                                <option value="Mercredi" {{ old('day_of_week', $meeting->day_of_week) == 'Mercredi' ? 'selected' : '' }}>Mercredi</option>
                                <option value="Jeudi" {{ old('day_of_week', $meeting->day_of_week) == 'Jeudi' ? 'selected' : '' }}>Jeudi</option>
                                <option value="Vendredi" {{ old('day_of_week', $meeting->day_of_week) == 'Vendredi' ? 'selected' : '' }}>Vendredi</option>
                                <option value="Samedi" {{ old('day_of_week', $meeting->day_of_week) == 'Samedi' ? 'selected' : '' }}>Samedi</option>
                                <option value="Dimanche" {{ old('day_of_week', $meeting->day_of_week) == 'Dimanche' ? 'selected' : '' }}>Dimanche</option>
                            </select>
                            @error('day_of_week') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="time" class="form-label">
                                <i class="far fa-clock me-1"></i> Heure
                            </label>
                            <input type="time" class="form-control @error('time') is-invalid @enderror" 
                                   id="time" name="time" value="{{ old('time', $meeting->time->format('H:i')) }}" required>
                            @error('time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="week_pattern" class="form-label">
                                <i class="fas fa-sync-alt me-1"></i> Fréquence
                            </label>
                            <select name="week_pattern" id="week_pattern" class="form-select @error('week_pattern') is-invalid @enderror" required>
                                <option value="weekly" {{ old('week_pattern', $meeting->week_pattern) == 'weekly' ? 'selected' : '' }}>Chaque semaine</option>
                                <option value="premier_lundi" {{ old('week_pattern', $meeting->week_pattern) == 'premier_lundi' ? 'selected' : '' }}>1er lundi du mois</option>
                                <option value="premier_mardi" {{ old('week_pattern', $meeting->week_pattern) == 'premier_mardi' ? 'selected' : '' }}>1er mardi du mois</option>
                                <option value="premier_mercredi" {{ old('week_pattern', $meeting->week_pattern) == 'premier_mercredi' ? 'selected' : '' }}>1er mercredi du mois</option>
                                <option value="premier_jeudi" {{ old('week_pattern', $meeting->week_pattern) == 'premier_jeudi' ? 'selected' : '' }}>1er jeudi du mois</option>
                                <option value="premier_vendredi" {{ old('week_pattern', $meeting->week_pattern) == 'premier_vendredi' ? 'selected' : '' }}>1er vendredi du mois</option>
                                <option value="premier_samedi" {{ old('week_pattern', $meeting->week_pattern) == 'premier_samedi' ? 'selected' : '' }}>1er samedi du mois</option>
                                <option value="premier_dimanche" {{ old('week_pattern', $meeting->week_pattern) == 'premier_dimanche' ? 'selected' : '' }}>1er dimanche du mois</option>
                                <option value="deuxieme_lundi" {{ old('week_pattern', $meeting->week_pattern) == 'deuxieme_lundi' ? 'selected' : '' }}>2ème lundi du mois</option>
                                <option value="deuxieme_mardi" {{ old('week_pattern', $meeting->week_pattern) == 'deuxieme_mardi' ? 'selected' : '' }}>2ème mardi du mois</option>
                                <option value="deuxieme_mercredi" {{ old('week_pattern', $meeting->week_pattern) == 'deuxieme_mercredi' ? 'selected' : '' }}>2ème mercredi du mois</option>
                                <option value="deuxieme_jeudi" {{ old('week_pattern', $meeting->week_pattern) == 'deuxieme_jeudi' ? 'selected' : '' }}>2ème jeudi du mois</option>
                                <option value="deuxieme_vendredi" {{ old('week_pattern', $meeting->week_pattern) == 'deuxieme_vendredi' ? 'selected' : '' }}>2ème vendredi du mois</option>
                                <option value="deuxieme_samedi" {{ old('week_pattern', $meeting->week_pattern) == 'deuxieme_samedi' ? 'selected' : '' }}>2ème samedi du mois</option>
                                <option value="deuxieme_dimanche" {{ old('week_pattern', $meeting->week_pattern) == 'deuxieme_dimanche' ? 'selected' : '' }}>2ème dimanche du mois</option>
                                <option value="troisieme_lundi" {{ old('week_pattern', $meeting->week_pattern) == 'troisieme_lundi' ? 'selected' : '' }}>3ème lundi du mois</option>
                                <option value="troisieme_mardi" {{ old('week_pattern', $meeting->week_pattern) == 'troisieme_mardi' ? 'selected' : '' }}>3ème mardi du mois</option>
                                <option value="troisieme_mercredi" {{ old('week_pattern', $meeting->week_pattern) == 'troisieme_mercredi' ? 'selected' : '' }}>3ème mercredi du mois</option>
                                <option value="troisieme_jeudi" {{ old('week_pattern', $meeting->week_pattern) == 'troisieme_jeudi' ? 'selected' : '' }}>3ème jeudi du mois</option>
                                <option value="troisieme_vendredi" {{ old('week_pattern', $meeting->week_pattern) == 'troisieme_vendredi' ? 'selected' : '' }}>3ème vendredi du mois</option>
                                <option value="troisieme_samedi" {{ old('week_pattern', $meeting->week_pattern) == 'troisieme_samedi' ? 'selected' : '' }}>3ème samedi du mois</option>
                                <option value="troisieme_dimanche" {{ old('week_pattern', $meeting->week_pattern) == 'troisieme_dimanche' ? 'selected' : '' }}>3ème dimanche du mois</option>
                                <option value="quatrieme_lundi" {{ old('week_pattern', $meeting->week_pattern) == 'quatrieme_lundi' ? 'selected' : '' }}>4ème lundi du mois</option>
                                <option value="quatrieme_mardi" {{ old('week_pattern', $meeting->week_pattern) == 'quatrieme_mardi' ? 'selected' : '' }}>4ème mardi du mois</option>
                                <option value="quatrieme_mercredi" {{ old('week_pattern', $meeting->week_pattern) == 'quatrieme_mercredi' ? 'selected' : '' }}>4ème mercredi du mois</option>
                                <option value="quatrieme_jeudi" {{ old('week_pattern', $meeting->week_pattern) == 'quatrieme_jeudi' ? 'selected' : '' }}>4ème jeudi du mois</option>
                                <option value="quatrieme_vendredi" {{ old('week_pattern', $meeting->week_pattern) == 'quatrieme_vendredi' ? 'selected' : '' }}>4ème vendredi du mois</option>
                                <option value="quatrieme_samedi" {{ old('week_pattern', $meeting->week_pattern) == 'quatrieme_samedi' ? 'selected' : '' }}>4ème samedi du mois</option>
                                <option value="quatrieme_dimanche" {{ old('week_pattern', $meeting->week_pattern) == 'quatrieme_dimanche' ? 'selected' : '' }}>4ème dimanche du mois</option>
                                <option value="dernier_lundi" {{ old('week_pattern', $meeting->week_pattern) == 'dernier_lundi' ? 'selected' : '' }}>Dernier lundi du mois</option>
                                <option value="dernier_mardi" {{ old('week_pattern', $meeting->week_pattern) == 'dernier_mardi' ? 'selected' : '' }}>Dernier mardi du mois</option>
                                <option value="dernier_mercredi" {{ old('week_pattern', $meeting->week_pattern) == 'dernier_mercredi' ? 'selected' : '' }}>Dernier mercredi du mois</option>
                                <option value="dernier_jeudi" {{ old('week_pattern', $meeting->week_pattern) == 'dernier_jeudi' ? 'selected' : '' }}>Dernier jeudi du mois</option>
                                <option value="dernier_vendredi" {{ old('week_pattern', $meeting->week_pattern) == 'dernier_vendredi' ? 'selected' : '' }}>Dernier vendredi du mois</option>
                                <option value="dernier_samedi" {{ old('week_pattern', $meeting->week_pattern) == 'dernier_samedi' ? 'selected' : '' }}>Dernier samedi du mois</option>
                                <option value="dernier_dimanche" {{ old('week_pattern', $meeting->week_pattern) == 'dernier_dimanche' ? 'selected' : '' }}>Dernier dimanche du mois</option>
                            </select>
                            @error('week_pattern') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="contribution_amount" class="form-label">
                                <i class="fas fa-money-bill-wave me-1"></i> Montant à contribuer (FCFA)
                            </label>
                            <input type="number" class="form-control @error('contribution_amount') is-invalid @enderror" 
                                   id="contribution_amount" name="contribution_amount" 
                                   value="{{ old('contribution_amount', $meeting->contribution_amount) }}" min="0" step="100">
                            @error('contribution_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                   value="1" {{ old('is_active', $meeting->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active" style="color: var(--text-light);">
                                <i class="fas fa-check-circle me-1" style="color: var(--lime-green);"></i>
                                Activer cette réunion
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn-add flex-grow-1" 
                                style="padding: 12px; justify-content: center; background: var(--dark-orange); box-shadow: 0 4px 15px rgba(232, 93, 4, 0.3);">
                            <i class="fas fa-save me-2"></i> Mettre à jour
                        </button>
                        <a href="{{ route('meetings.index') }}" class="btn-cancel">
                            <i class="fas fa-times me-2"></i> Annuler
                        </a>
                    </div>
                </form>

                <!-- Infos supplémentaires -->
                <div class="mt-4 pt-3" style="border-top: 1px solid rgba(168, 230, 0, 0.1);">
                    <div class="row text-muted" style="font-size: 0.85rem;">
                        <div class="col-md-6">
                            <i class="far fa-clock me-1"></i>
                            Créée le : {{ $meeting->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div class="col-md-6 text-md-end">
                            <i class="fas fa-{{ $meeting->is_active ? 'check-circle' : 'pause-circle' }} me-1" 
                               style="color: {{ $meeting->is_active ? 'var(--lime-green)' : 'var(--text-muted)' }};">
                            </i>
                            Statut : {{ $meeting->is_active ? '✅ Active' : '⏸️ Désactivée' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
