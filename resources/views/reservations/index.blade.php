@extends('layouts.app')

@section('title', 'Liste des réservations')

@section('content')
    <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 2rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding-bottom: 1.25rem; margin-bottom: 1.5rem; border-bottom: 1px solid #f3f4f6;">
            <div>
                <h2 style="margin: 0; font-size: 1.45rem; font-weight: 700; letter-spacing: -0.02em; color: #111827;">{{ __('Réservations') }}</h2>
            </div>
            @auth
                <a href="{{ route('reservations.create') }}" class="btn" style="border-radius: 9999px; padding: 0.5rem 1.1rem; font-weight: 500;">{{ __('+ Nouvelle réservation') }}</a>
            @endauth
        </div>

    <div class="search-box" style="border: none; padding: 0; margin-bottom: 1.5rem; background: transparent; box-shadow: none;">
        <label for="search" class="search-label" style="display: block; margin-bottom: 0.5rem;">{{ __('Rechercher une réservation') }}</label>
        <input id="search" 
               type="search" 
               class="search-input"
               style="border-radius: 9999px; padding: 0.65rem 1.1rem;"
               placeholder="{{ __('Court, joueur, surface') }}" 
               autocomplete="off" 
               data-search-url="{{ route('recherche.reservations') }}" 
               data-searching="{{ __('Recherche en cours...') }}" 
               data-empty="{{ __('Aucun résultat.') }}" 
               data-count="{{ __(':count résultat(s).') }}" 
               data-error="{{ __('Recherche temporairement indisponible.') }}">
        <p id="search-status" role="status" aria-live="polite" class="search-status"></p>
        <ul id="search-results" class="search-results"></ul>
    </div>

    <table>
        <thead>
            <tr>
                <th>{{ __('Terrain') }}</th>
                <th>{{ __('Joueur') }}</th>
                <th>{{ __('Début') }}</th>
                <th>{{ __('Fin') }}</th>
                <th>{{ __('Statut') }}</th>
                <th>{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservations as $reservation)
                <tr>
                    <td>
                        <strong>{{ $reservation->terrain?->nom_terrain }}</strong>
                        <div style="font-size: 0.85rem; color: #6c757d;">{{ $reservation->terrain?->surface }} ({{ $reservation->terrain?->emplacement }})</div>
                    </td>
                    <td>{{ $reservation->user?->name ?? __('Anonyme') }}</td>
                    <td>{{ $reservation->date_heure_debut?->format('Y-m-d H:i') }}</td>
                    <td>{{ $reservation->date_heure_fin?->format('Y-m-d H:i') }}</td>
                    <td>
                        <span class="status-{{ $reservation->statut }}">
                            {{ $reservation->statut === 'confirmee' ? __('Confirmée') : __('Annulée') }}
                        </span>
                    </td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-sm btn-secondary">{{ __('Voir') }}</a>
                            @can('update', $reservation)
                                <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-sm btn-outline">{{ __('Modifier') }}</a>
                            @endcan
                            @can('delete', $reservation)
                                <form method="post" action="{{ route('reservations.destroy', $reservation) }}" style="display: inline;" onsubmit="return confirm('{{ __('Supprimer cette réservation ?') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">{{ __('Supprimer') }}</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem; color: #6c757d;">
                        {{ __('Aucune réservation trouvée pour le moment.') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

        <div class="pagination-container">
            {{ $reservations->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/recherche.js') }}" defer></script>
@endpush
