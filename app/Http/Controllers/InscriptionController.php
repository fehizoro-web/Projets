<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscription;

class InscriptionController extends Controller
{
    public function index()
    {
        $inscriptions = Inscription::all();

        return response()->json([
            'inscriptions' => $inscriptions
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:inscriptions,email',
            'telephone' => 'required|string|max:20',
            'formation_id' => 'required|integer'
        ]);

        $inscription = Inscription::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'formation_id' => $request->formation_id,
        ]);

        return response()->json([
            'message' => 'Inscription créée avec succès',
            'inscription' => $inscription
        ], 201);
    }

    public function show($id)
    {
        $inscription = Inscription::find($id);

        if (!$inscription) {
            return response()->json([
                'message' => 'Inscription non trouvée'
            ], 404);
        }

        return response()->json([
            'inscription' => $inscription
        ]);
    }

    public function update(Request $request, $id)
    {
        $inscription = Inscription::find($id);

        if (!$inscription) {
            return response()->json([
                'message' => 'Inscription non trouvée'
            ], 404);
        }

        $request->validate([
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:inscriptions,email,' . $id,
            'telephone' => 'sometimes|string|max:20',
            'formation_id' => 'sometimes|integer'
        ]);

        $updateData = [];

        if ($request->has('nom')) {
            $updateData['nom'] = $request->nom;
        }

        if ($request->has('prenom')) {
            $updateData['prenom'] = $request->prenom;
        }

        if ($request->has('email')) {
            $updateData['email'] = $request->email;
        }

        if ($request->has('telephone')) {
            $updateData['telephone'] = $request->telephone;
        }

        if ($request->has('formation_id')) {
            $updateData['formation_id'] = $request->formation_id;
        }

        $inscription->update($updateData);

        return response()->json([
            'message' => 'Inscription mise à jour avec succès',
            'inscription' => $inscription
        ]);
    }

    public function destroy($id)
    {
        $inscription = Inscription::find($id);

        if (!$inscription) {
            return response()->json([
                'message' => 'Inscription non trouvée'
            ], 404);
        }

        $inscription->delete();

        return response()->json([
            'message' => 'Inscription supprimée avec succès'
        ]);
    }
}