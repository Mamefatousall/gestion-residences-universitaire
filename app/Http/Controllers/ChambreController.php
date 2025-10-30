<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use Illuminate\Http\Request;
use App\Models\DemandeLogement;
use Illuminate\Support\Facades\Auth;
use App\Models\ChambreEtudiant;


class ChambreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    

    public function index()
    {
       $chambres = Chambre::paginate(10);

       $statistiques = [];

       if (Auth::user()->role === 'admin') {
       foreach (Chambre::all() as $chambre) {
           $occupants = ChambreEtudiant::where('chambre_id', $chambre->chambre_id)->count();
           $pourcentage = $chambre->capacite > 0 ? $occupants / $chambre->capacite : 0;

           // Labels : "Chambre 123"
           $labels[] = 'Chambre ' . $chambre->numero;
           $data[] = $occupants;

           if ($pourcentage == 1) {
               $colors[] = '#dc3545'; // Rouge
           } elseif ($pourcentage >= 0.5) {
               $colors[] = '#ffc107'; // Jaune
           } else {
               $colors[] = '#28a745'; // Vert
           }
    }
}

    return view('admin.chambres.index', compact('chambres', 'labels', 'data', 'colors'));

}



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.chambres.create');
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
        'numero' => 'required|string|unique:chambres,numero',
        'type' => 'required|string',
        'capacite' => 'required|integer|min:1',
      ]);

     Chambre::create([
        'numero' => $request->numero,
        'type' => $request->type,
        'capacite' => $request->capacite,
     ]);

     return redirect()->route('chambres.index')->with('success', 'Chambre ajoutée avec succès.');
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Chambre  $chambre
     * @return \Illuminate\Http\Response
     */
    public function show(Chambre $chambre)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Chambre  $chambre
     * @return \Illuminate\Http\Response
     */
    public function edit(Chambre $chambre)
    {
        return view('admin.chambres.edit', compact('chambre'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Chambre  $chambre
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Chambre $chambre)
    {
        $request->validate([
            'type' => 'required|string|max:100',
            'capacite' => 'required|integer|min:1|max:10',
        ]);

        $chambre->update($request->all());

        return redirect()->route('chambres.index')->with('success', 'Chambre modifiée.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Chambre  $chambre
     * @return \Illuminate\Http\Response
     */
    public function destroy(Chambre $chambre)
    {
        $chambre->delete();
        return redirect()->route('chambres.index')->with('error', 'Chambre supprimée.');
    }
    //======PASSE ETUDIANT======
    public function voirChambre()
    {
        $etudiantId = Auth::user()->etudiant->etudiant_id;

        $affectation = ChambreEtudiant::with('chambre')
            ->where('etudiant_id', $etudiantId)
            ->first();

        if (!$affectation || !$affectation->chambre) {
            return redirect()->back()->with('error', 'Aucune chambre assignée.');
        }

        $colocataires = ChambreEtudiant::where('chambre_id', $affectation->chambre_id)
            ->where('etudiant_id', '!=', $etudiantId)
            ->with('etudiant')
            ->get();

        return view('etudiants.demandes.chambre', [
            'chambre' => $affectation->chambre,
            'date_debut' => $affectation->date_debut,
            'date_fin' => $affectation->date_fin,
            'colocataires' => $colocataires,
        ]);
    }
}
