<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChambreEtudiant;
use App\Models\DemandeLogement;
use Illuminate\Support\Facades\Auth;
use App\Models\Chambre;

class ChambreEtudiantController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,etudiant_id',
            'chambre_id' => 'required|exists:chambres,chambre_id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $chambre = Chambre::findOrFail($request->chambre_id);

        // Vérifier les places restantes
        if ($chambre->placesRestantes() <= 0) {
            return back()->with('error', 'La chambre sélectionnée est pleine.');
        }

        // Créer l’affectation
        ChambreEtudiant::create([
            'etudiant_id' => $request->etudiant_id,
            'chambre_id' => $request->chambre_id,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);

        // Mettre à jour le statut de la demande
        $demande = DemandeLogement::find($request->demande_logement_id);
        if ($demande) {
            $demande->statut = 'accepte';
            $demande->save();
        }

        return redirect()->route('admin.demandes.index')->with('success', 'Chambre affectée avec succès.');
    }

    public function voirChambre()
    {
     $demande = DemandeLogement::with('chambre')
        ->where('etudiant_id', Auth::id())
        ->where('statut', 'accepte')
        ->first();

     if (!$demande || !$demande->chambre) {
        return redirect()->back()->with('error', 'Aucune chambre assignée.');
     }

     $colocataires = DemandeLogement::where('chambre_id', $demande->chambre_id)
        ->where('statut', 'accepte')
        ->where('etudiant_id', '!=', Auth::id())
        ->with('etudiant')
        ->get();

     return view('etudiants.demandes.chambre', [
        'chambre' => $demande->chambre,
        'date_debut' => $demande->date_debut,
        'date_fin' => $demande->date_fin,
        'colocataires' => $colocataires,
     ]);
    }

}
