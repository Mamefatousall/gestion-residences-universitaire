<?php

namespace App\Http\Controllers;

use App\Models\DemandeEtudiant;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Etudiant;
use App\Models\DemandeLogement;

class DemandeEtudiantController extends Controller
{
    public function index()
    {
        $demandes = DemandeEtudiant::with(['etudiant', 'demandeLogement'])->get();
        return view('demande_etudiant.index', compact('demandes'));
    }

    public function create()
    {
        $etudiants = Etudiant::all();
        $demandes = DemandeLogement::all();

        return view('demande_etudiant.create', compact('etudiants', 'demandes'));
    }

    public function store(Request $request)
    {
        // Vérification de la période autorisée
        $dateActuelle = Carbon::now();
        $dateDebut = Carbon::create(2025, 6, 1);
        $dateFin = Carbon::create(2025, 12, 31);

        if (!$dateActuelle->between($dateDebut, $dateFin)) {
            return back()->with('error', 'Les demandes sont ouvertes du 1er juin au 31 décembre 2025.');
        }

        // Validation
        $validated = $request->validate([
            'etudiant_id' => 'required|exists:etudiants,etudiant_id',
            'demande_logement_id' => 'required|exists:demande_logements,demande_logement_id',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        DemandeEtudiant::create($validated);

        return redirect()->route('demande-etudiant.index')->with('success', 'Demande enregistrée.');
    }

    public function show(DemandeEtudiant $demandeEtudiant)
    {
        return view('demande_etudiant.show', compact('demandeEtudiant'));
    }

    public function edit(DemandeEtudiant $demandeEtudiant)
    {
        return view('demande_etudiant.edit', compact('demandeEtudiant'));
    }

    public function update(Request $request, DemandeEtudiant $demandeEtudiant)
    {
        $validated = $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        $demandeEtudiant->update($validated);

        return redirect()->route('demande-etudiant.index')->with('success', 'Demande mise à jour.');
    }

    public function destroy(DemandeEtudiant $demandeEtudiant)
    {
        $demandeEtudiant->delete();
        return redirect()->route('demande-etudiant.index')->with('success', 'Demande supprimée.');
    }
}
