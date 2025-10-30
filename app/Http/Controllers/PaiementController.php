<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use Illuminate\Http\Request;
use App\Models\Etudiant;
use Illuminate\Support\Facades\Auth;

class PaiementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $paiements = Paiement::with('etudiant')->latest()->get();
        return view('paiements.index', compact('paiements'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $etudiant = auth()->user()->etudiant;

        if ($etudiant->statut != 1) {
            abort(403, 'Accès refusé. Étudiant non accepté.');
        }

        return view('paiements.form', compact('etudiant'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   public function store(Request $request)
    {
        $request->validate([
            'montant' => 'required|numeric',
            'methode' => 'required|string',
            'reference' => 'required|string|max:255',
            'type_paiement' => 'required|string|in:Inscription,Mensualité', 
        ]);

        $etudiant = Etudiant::where('etudiant_id', Auth::id())->first();

        if (!$etudiant || $etudiant->statut != 1) {
            return redirect()->back()->with('error', "Vous n'êtes pas autorisé à effectuer ce paiement.");
        }

        Paiement::create([
            'etudiant_id' => $etudiant->etudiant_id,
            'montant' => $request->montant,
            'methode' => $request->methode,
            'date_paiement' => now(),
            'reference' => $request->reference, 
        ]);

        return redirect()->back()->with('success', 'Votre paiement a été effectué avec succès. Une confirmation a été envoyée à votre adresse email.');
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Paiement  $paiement
     * @return \Illuminate\Http\Response
     */
    public function show(Paiement $paiement)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Paiement  $paiement
     * @return \Illuminate\Http\Response
     */
    public function edit(Paiement $paiement)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Paiement  $paiement
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Paiement $paiement)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Paiement  $paiement
     * @return \Illuminate\Http\Response
     */
    public function destroy(Paiement $paiement)
    {
        //
    }


    public function choix()
{
    return view('paiements.choix');
}

public function inscriptionForm()
{
    $etudiant = auth()->user()->etudiant;

    if (!$etudiant || $etudiant->statut != 1) {
        abort(403, 'Accès refusé. Étudiant non accepté.');
    }

    return view('paiements.inscription', compact('etudiant'));
}


    
}
