<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Terrain;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TerrainController extends Controller
{
    public function index(): JsonResponse
    {
        $terrains = Terrain::query()
            ->orderBy('nom_terrain')
            ->get(['id', 'nom_terrain', 'surface', 'emplacement', 'en_maintenance']);

        return response()->json([
            'data' => $terrains,
        ]);
    }

    public function toggleMaintenance(Request $request, Terrain $terrain): JsonResponse
    {
        if (! in_array($request->user()->role, [User::ROLE_MANAGER, 'admin'], true)) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        $terrain->update([
            'en_maintenance' => ! $terrain->en_maintenance,
        ]);

        return response()->json([
            'data' => $terrain->only(['id', 'nom_terrain', 'surface', 'emplacement', 'en_maintenance']),
        ]);
    }
}
