<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formation;

class FormationController extends Controller
{
    // Liste des formations
    public function index()
    {
        $formations = Formation::select(
            'id',
            'nom',
            'module',
            'prix',
            'created_at',
            'updated_at'
        )->get();

        return response()->json([
            'formations' => $formations
        ]);
    }

    // Ajouter une formation
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'module' => 'required|string|max:255',
            'prix' => 'required|numeric'
        ]);

        $formation = Formation::create([
            'nom' => $request->nom,
            'module' => $request->module,
            'prix' => $request->prix,
        ]);

        return response()->json([
            'message' => 'Formation créée avec succès',
            'formation' => $formation
        ], 201);
    }

    // Afficher une formation
    public function show($id)
    {
        $formation = Formation::find($id);

        if (!$formation) {
            return response()->json([
                'message' => 'Formation non trouvée'
            ], 404);
        }

        return response()->json([
            'formation' => $formation
        ]);
    }

    // Modifier une formation
    public function update(Request $request, $id)
    {
        $formation = Formation::find($id);

        if (!$formation) {
            return response()->json([
                'message' => 'Formation non trouvée'
            ], 404);
        }

        $request->validate([
            'nom' => 'sometimes|string|max:255',
            'module' => 'sometimes|string|max:255',
            'prix' => 'sometimes|numeric'
        ]);

        $updateData = [];

        if ($request->has('nom')) {
            $updateData['nom'] = $request->nom;
        }

        if ($request->has('module')) {
            $updateData['module'] = $request->module;
        }

        if ($request->has('prix')) {
            $updateData['prix'] = $request->prix;
        }

        $formation->update($updateData);

        return response()->json([
            'message' => 'Formation mise à jour avec succès',
            'formation' => $formation
        ]);
    }

    // Supprimer une formation
    public function destroy($id)
    {
        $formation = Formation::find($id);

        if (!$formation) {
            return response()->json([
                'message' => 'Formation non trouvée'
            ], 404);
        }

        $formation->delete();

        return response()->json([
            'message' => 'Formation supprimée avec succès'
        ]);
    }
}