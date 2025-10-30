<?php

namespace App\Http\Controllers;

use App\Models\DemandeLogement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Chambre;
use App\Models\Affectation;
use App\Models\Etudiant;
use App\Notifications\DemandeLogementAcceptee;

class DemandeLogementController extends Controller
{
    /**
     * Affiche la page d'accueil étudiante avec les boutons.
     */
    public function dashboard()
    {
        return view('etudiants.dashboard');
    }

    /**
     * Affiche le formulaire de demande.
     */
    public function create()
    {
        $demande = DemandeLogement::where('etudiant_id', Auth::id())->first();

        return view('etudiants.demandes.create', compact('demande'));
    }

    /**
     * Enregistre une nouvelle demande.
     */
    public function store(Request $request)
    {

        $request->validate([
            'objet_demande' => 'required|string|max:255',
            'contenu' => 'required|string',
            'date_soumission' => 'required|date',
            'certificat_inscription' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'attestation_medicale' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'piece_identite' => 'required|file|mimes:jpg,jpeg,png,pdf',
        ]);
        $certificatPath = $request->file('certificat_inscription')->store('certificats', 'public');
        $attestationPath = $request->file('attestation_medicale')->store('attestations', 'public');
        $pieceIdentitePath = $request->file('piece_identite')->store('identites', 'public');
        $existing = DemandeLogement::where('etudiant_id', Auth::id())->first();

        if ($existing) {
            return back()->with('error', 'Vous avez déjà soumis une demande.');
        }



        $etudiant = Auth::user()->etudiant;

        DemandeLogement::create([
            'etudiant_id' => $etudiant->etudiant_id,
            'objet_demande' => $request->objet_demande,
            'contenu' => $request->contenu,
            'date_soumission' => $request->date_soumission,
            'statut' => 'en_attente',
            'certificat_inscription' => $certificatPath,
            'attestation_medicale' => $attestationPath,
            'piece_identite' => $pieceIdentitePath,
        ]);

        return redirect()->route('demande-logement.etat')->with('success', 'Demande soumise avec succès.');
    }

    /**
     * Affiche l'état de la demande.
     */
    public function etat()
    {
        $demande = DemandeLogement::where('etudiant_id', Auth::id())->first();

        return view('etudiants.demandes.etat', compact('demande'));
    }

    //========= Admin ======

    public function liste(Request $request)
    {
        $statut = $request->get('statut');
        //$demande = DemandeLogement::with(['etudiant.user', 'etudiant.chambreEtudiant.chambre'])->get();
        $demande = DemandeLogement::with(['etudiant.user','etudiant.chambreEtudiant.chambre'])->where('statut', 'accepte')->get();


        $query = DemandeLogement::with(['etudiant', 'chambre']);

        if ($statut && in_array($statut, ['en_attente', 'accepte', 'refuse'])) {
            $query->where('statut', $statut);
        }

        $demande = $query->latest()->get();
        $nombreEnAttente = DemandeLogement::where('statut', 'en_attente')->count();

        return view('admin.demandes.index', compact('demande', 'statut', 'nombreEnAttente'));
    }

    public function accepter($id)
    {
        $demande = DemandeLogement::findOrFail($id);

        // Vérifie que l'étudiant existe
        $etudiant = Etudiant::where('etudiant_id', $demande->etudiant_id)->first();

        if (!$etudiant) {
        abort(404, "Étudiant non trouvé avec l'id {$demande->etudiant_id}");
        }

        // Mise à jour de la demande
        $demande->statut = 'accepte';
        $demande->save();

        // Mise à jour du statut de l'étudiant
        $etudiant->statut = 1;
        $etudiant->save();
        $etudiant->notify(new DemandeLogementAcceptee($etudiant));
       

        return redirect()->route('admin.demandes.index')->with('success', 'Demande acceptée avec succès et notification envoyée..');
    }


   public function accepterDemande($id)
    {
        $demande = DemandeLogement::findOrFail($id);

        // Vérifier s’il est déjà accepté ou assigné
        if ($demande->statut === 'accepte' && $demande->chambre_id) {
            return back()->with('error', 'Cette demande est déjà acceptée avec une chambre assignée.');
        }

        // Trouver une chambre disponible
        $chambreDisponible = Chambre::all()->filter(function ($chambre) {
          return $chambre->placesRestantes() > 0;
        })->first();

        if (!$chambreDisponible) {
            return back()->with('error', 'Aucune chambre disponible.');
        }

        // Définir les dates de début et de fin
        $dateDebut = now();
        $dateFin = now()->addMonths(10);

        // Mise à jour de la demande
        $demande->update([
            'statut' => 'accepte',
            'chambre_id' => $chambreDisponible->chambre_id,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ]);

        // Mise à jour du statut de l'étudiant
        $etudiant = Etudiant::where('etudiant_id', $demande->etudiant_id)->first();
        if ($etudiant) {
            $etudiant->statut = 1;
            $etudiant->save();
        }

        return back()->with('success', 'Demande acceptée et chambre assignée automatiquement.');
    }



    public function refuser($id)
    {
        $demande = DemandeLogement::findOrFail($id);
        $demande->statut = 'refuse';
        $demande->save();

        return redirect()->route('admin.demandes.index')->with('error', 'Demande refusée.');
    }

    public function formAffectation($id)
    {
        $demande = DemandeLogement::with('etudiant')->findOrFail($id);

        $chambres = Chambre::all()->filter(function ($chambre) {
            return $chambre->placesRestantes() > 0;
        });

        return view('admin.demandes.affecter', compact('demande', 'chambres'));
    }

    public function affecterChambre(Request $request, $id)
    {
        $request->validate([
            'chambre_id' => 'required|exists:chambres,chambre_id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $demande = DemandeLogement::findOrFail($id);
        $chambre = Chambre::findOrFail($request->chambre_id);

        if ($chambre->placesRestantes() <= 0) {
            return back()->with('error', 'Cette chambre est déjà pleine.');
        }

        $demande->chambre_id = $request->chambre_id;
        $demande->date_debut = $request->date_debut;
        $demande->date_fin = $request->date_fin;
        $demande->save();

        $existe = \App\Models\ChambreEtudiant::where('etudiant_id', $demande->etudiant_id)->exists();

        if ($existe) {
          return redirect()->back()->with('error', 'Cet étudiant est déjà affecté à une chambre.');
        }

        return redirect()->route('admin.demandes.index')->with('success', 'Chambre affectée avec succès.');
    }

    public function showAffectationForm($id)
    {
        $demande = DemandeLogement::findOrFail($id);

        // Récupérer les chambres disponibles (adapter selon la logique métier)
        $chambres = Chambre::all();

        return view('admin.demandes.affecter', compact('demande', 'chambres'));
    }

    public function storeAffectation(Request $request, $id)
    {
        $request->validate([
            'chambre_id' => 'required|exists:chambres,chambre_id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $demande = DemandeLogement::findOrFail($id);
        $chambre = Chambre::findOrFail($request->chambre_id);

        // Vérifier que l'étudiant existe
        $this->ensureEtudiantExists($demande->etudiant_id);

        if ($chambre->placesRestantes() <= 0) {
            return redirect()->back()->with('error', 'La chambre sélectionnée est pleine.');
        }

        Affectation::create([
            'demande_logement_id' => $demande->demande_logement_id,
            'chambre_id' => $chambre->chambre_id,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);

        return redirect()->route('admin.demandes.index')->with('success', 'Chambre affectée avec succès.');
    }

    /**
     * Vérifie que l'étudiant existe sinon abort 404
     */
    protected function ensureEtudiantExists(int $etudiant_id)
    {
        $etudiant = Etudiant::where('etudiant_id', $etudiant_id)->first();

        if (!$etudiant) {
            abort(404, "Étudiant non trouvé avec l'id $etudiant_id");
        }
    }

    public function show($id)
    {

       $demande = DemandeLogement::with('etudiant')->findOrFail($id);
       return view('admin.demandes.show', compact('demande'));
    }
}