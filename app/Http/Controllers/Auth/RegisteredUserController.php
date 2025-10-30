<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Etudiant;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
  public function store(Request $request)
{
    $request->validate([
     'matricule' => 'required|string|unique:etudiants|max:20',
     'nom' => 'required|string|max:100',
     'prenom' => 'required|string|max:100',
     'sexe' => 'required|in:Homme,Femme',
     'ville' => 'required|string|max:100',
     'telephone' => 'required|string|max:20',
     'niveau_etude' => 'required|string|max:100',
     'email' => 'required|string|email|max:255|unique:users',
     'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);


    // Création du user
    $user = User::create([
        'name' => $request->prenom . ' ' . strtoupper($request->nom),
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'etudiant',
    ]);


    // Création de l'étudiant avec le même ID que le user
    Etudiant::create([
      'etudiant_id' => $user->id,    // <-- IMPORTANT, sans ça insertion échoue
      'matricule' => $request->matricule,  
     'nom' => $request->nom,
     'prenom' => $request->prenom,
     'sexe' => $request->sexe,
     'ville' => $request->ville,
     'telephone' => $request->telephone,
     'email' => $request->email,
     'password' => Hash::make($request->password),
     'role' => 'etudiant',
     'statut' => 0,
     'niveau_etude' => $request->niveau_etude,
   ]);


    Auth::login($user);

    return redirect(RouteServiceProvider::HOME);
}

}
