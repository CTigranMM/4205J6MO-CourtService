<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $reservations = Reservation::query()
            ->with(['terrain', 'user'])
            ->latest('date_heure_debut')
            ->paginate(15);

        return ReservationResource::collection($reservations);
    }

    public function show(Reservation $reservation): ReservationResource
    {
        $reservation->load(['terrain', 'user']);

        return new ReservationResource($reservation);
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'terrain_id' => ['required', 'integer', 'exists:terrains,id'],
            'date_heure_debut' => ['required', 'date'],
            'date_heure_fin' => ['required', 'date', 'after:date_heure_debut'],
            'statut' => ['sometimes', 'string', 'in:confirmee,annulee'],
        ]);

        $debut = CarbonImmutable::parse($validated['date_heure_debut']);
        $fin = CarbonImmutable::parse($validated['date_heure_fin']);

        if (Reservation::chevaucheCreneau((int) $validated['terrain_id'], $debut, $fin)) {
            throw ValidationException::withMessages([
                'date_heure_debut' => ['Ce créneau chevauche une réservation confirmée existante.'],
            ]);
        }

        $reservation = Reservation::create([
            'terrain_id' => $validated['terrain_id'],
            'user_id' => $request->user()->id,
            'date_heure_debut' => $debut,
            'date_heure_fin' => $fin,
            'statut' => $validated['statut'] ?? 'confirmee',
        ]);

        $reservation->load(['terrain', 'user']);

        return (new ReservationResource($reservation))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Reservation $reservation): ReservationResource
    {
        Gate::authorize('update', $reservation);

        $validated = $request->validate([
            'terrain_id' => ['sometimes', 'integer', 'exists:terrains,id'],
            'date_heure_debut' => ['sometimes', 'date'],
            'date_heure_fin' => ['sometimes', 'date', 'after:date_heure_debut'],
            'statut' => ['sometimes', 'string', 'in:confirmee,annulee'],
        ]);

        $terrainId = (int) ($validated['terrain_id'] ?? $reservation->terrain_id);
        $debut = CarbonImmutable::parse($validated['date_heure_debut'] ?? $reservation->date_heure_debut);
        $fin = CarbonImmutable::parse($validated['date_heure_fin'] ?? $reservation->date_heure_fin);

        if ($fin->lessThanOrEqualTo($debut)) {
            throw ValidationException::withMessages([
                'date_heure_fin' => ['La date de fin doit être postérieure à la date de début.'],
            ]);
        }

        if (Reservation::chevaucheCreneau($terrainId, $debut, $fin, $reservation->id)) {
            throw ValidationException::withMessages([
                'date_heure_debut' => ['Ce créneau chevauche une réservation confirmée existante.'],
            ]);
        }

        $reservation->update([
            'terrain_id' => $terrainId,
            'date_heure_debut' => $debut,
            'date_heure_fin' => $fin,
            'statut' => $validated['statut'] ?? $reservation->statut,
        ]);

        $reservation->load(['terrain', 'user']);

        return new ReservationResource($reservation);
    }

    public function destroy(Reservation $reservation): Response
    {
        Gate::authorize('delete', $reservation);

        $reservation->delete();

        return response()->noContent();
    }
}
