<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Suivi;
use App\Models\Paiement;

class SuiviController extends Controller
{
    public function index()
    {
        $suivis = Suivi::with('paiement')
            ->select(
                'id',
                'paiement_id',
                'etat',
                'commentaire',
                'date_suivi',
                'created_at',
                'updated_at'
            )
            ->get();

        return response()->json([
            'suivis' => $suivis
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'paiement_id' => 'required|exists:paiements,id',
            'etat' => 'required|string|max:255',
            'commentaire' => 'nullable|string',
            'date_suivi' => 'required|date'
        ]);

        $suivi = Suivi::create([
            'paiement_id' => $request->paiement_id,
            'etat' => $request->etat,
            'commentaire' => $request->commentaire,
            'date_suivi' => $request->date_suivi,
        ]);

        return response()->json([
            'message' => 'Suivi créé avec succès',
            'suivi' => $suivi->load('paiement')
        ], 201);
    }

    public function show($id)
    {
        $suivi = Suivi::with('paiement')
            ->find($id);

        if (!$suivi) {
            return response()->json([
                'message' => 'Suivi non trouvé'
            ], 404);
        }

        return response()->json([
            'suivi' => $suivi
        ]);
    }

    public function update(Request $request, $id)
    {
        $suivi = Suivi::find($id);

        if (!$suivi) {
            return response()->json([
                'message' => 'Suivi non trouvé'
            ], 404);
        }

        $request->validate([
            'paiement_id' => 'sometimes|exists:paiements,id',
            'etat' => 'sometimes|string|max:255',
            'commentaire' => 'sometimes|string',
            'date_suivi' => 'sometimes|date'
        ]);

        $suivi->update($request->only([
            'paiement_id',
            'etat',
            'commentaire',
            'date_suivi'
        ]));

        return response()->json([
            'message' => 'Suivi mis à jour avec succès',
            'suivi' => $suivi->load('paiement')
        ]);
    }

    public function destroy($id)
    {
        $suivi = Suivi::find($id);

        if (!$suivi) {
            return response()->json([
                'message' => 'Suivi non trouvé'
            ], 404);
        }

        $suivi->delete();

        return response()->json([
            'message' => 'Suivi supprimé avec succès'
        ]);
    }
}