<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Paiement;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\Periode;

class EtudiantController extends Controller
{
    public function index()
    {
      $etudiants = Etudiant::where('statut', true)->get();
      return view('etudiants.index', compact('etudiants'));
     }


    public function create()
    {
        return view('etudiants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|unique:etudiants',
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:etudiants',
            'password' => 'required|min:6',
        ]);

        Etudiant::create([
        ...$request->except('password'),
        'password' => Hash::make($request->password),
        'statut' => true, // ➕ on active l'étudiant ajouté
     ]);



        return redirect()->route('etudiants.index')->with('success', 'Étudiant ajouté');
    }

    public function edit(Etudiant $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $request->validate([
            'email' => 'required|email|unique:etudiants,email,' . $etudiant->id,
        ]);

        $etudiant->update($request->all());

        return redirect()->route('etudiants.index')->with('success', 'Mis à jour');
    }

    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();
        return redirect()->route('etudiants.index')->with('success', 'Supprimé');
    }
    public function dashboard()
    {
        $periode = Periode::whereYear('date_debut', Carbon::now()->year)
                          ->whereYear('date_fin', Carbon::now()->year)
                          ->latest()
                          ->first();

        return view('etudiants.dashboards', [
            'periode' => $periode ?? null
        ]);
    
    }

    public function profil()
    {
        $user = auth()->user();

        $etudiant = Etudiant::with('inscriptions')->find($user->id); // car etudiant_id == user->id

        if (!$etudiant) {
            return view('etudiants.profil-vide'); // ou affiche un message : "Aucune donnée étudiante trouvée"
        }

        return view('etudiants.profil', compact('etudiant'));
    }



    public function paiement()
    {
        return view('paiements.create'); // ou le nom exact de ta vue
    }
    public function show()
    {
        return view('etudiants.home'); // crée aussi la vue resources/views/etudiants/home.blade.php
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $etudiant = auth()->user()->etudiant;

        if (!$etudiant) {
            return back()->with('error', 'Aucun étudiant lié à ce compte.');
        }

        $file = $request->file('photo');
        $fileName = time() . '.' . $file->getClientOriginalExtension();

        // Stockage dans storage/app/public/photos/etudiants
        $file->storeAs('public/photos/etudiants', $fileName);

        // Supprimer l'ancienne photo
        if ($etudiant->photo) {
            Storage::delete('public/photos/etudiants/' . $etudiant->photo);
        }

        $etudiant->photo = $fileName;
        $etudiant->save();

        return back()->with('success', 'Photo de profil mise à jour avec succès.');
    }


    
    
}
