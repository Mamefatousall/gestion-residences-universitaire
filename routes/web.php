<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ChambreController;
use App\Http\Controllers\ChambreEtudiantController;
use App\Http\Controllers\DemandeLogementController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\DemandeEtudiantController;
use App\Http\Controllers\Admin\PeriodeDemandeController;
use App\Http\Controllers\Admin\InscriptionController;

Route::get('/', function () {
    return view('welcome');
});

// Tableau de bord commun
Route::get('/dashboard', function () {
    return view('dashboard'); 
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';


// ========================== ADMIN ==========================
Route::middleware(['auth', 'role:admin'])->group(function () {

    // CRUD Étudiants (admin uniquement)
    //Route::resource('etudiants', EtudiantController::class);
    Route::get('/etudiants/index', [EtudiantController::class, 'index'])->name('etudiants.index');
    Route::get('/etudiants/edit', [EtudiantController::class, 'edit'])->name('etudiants.edit');
    Route::get('/etudiants/create', [EtudiantController::class, 'create'])->name('etudiants.create');
    Route::get('/etudiants/destroy', [EtudiantController::class, 'destroy'])->name('etudiants.destroy');
    Route::get('/etudiants/store', [EtudiantController::class, 'destroy'])->name('etudiants.store');
    

    // CRUD Chambres
    Route::resource('chambres', ChambreController::class);
    

    // Liste des demandes
    Route::get('/admin/demandes', [DemandeLogementController::class, 'liste'])
        ->name('admin.demandes.index');

    // Accepter/refuser une demande
    Route::post('/admin/demandes/{id}/accepter', [DemandeLogementController::class, 'accepter'])
        ->name('admin.demandes.accepter');
    Route::post('/admin/demandes/{id}/accepter-auto', [DemandeLogementController::class, 'accepterDemande'])->name('admin.demandes.accepter.auto');


    Route::post('/admin/demandes/{id}/refuser', [DemandeLogementController::class, 'refuser'])
        ->name('admin.demandes.refuser');

    // Affectation de chambre (formulaire et enregistrement)
    Route::get('/admin/demandes/{id}/affecter', [DemandeLogementController::class, 'showAffectationForm'])
        ->name('admin.demandes.affecter');

    Route::post('/chambre-etudiant/affecter', [ChambreEtudiantController::class, 'store'])->name('chambre-etudiant.store');

    Route::resource('demande-etudiant', DemandeEtudiantController::class);

    Route::get('/paiements', [PaiementController::class, 'index'])->name('admin.paiements.index');
    Route::get('/admin/demandes/{id}/show', [DemandeLogementController::class, 'show'])
    ->name('admin.demandes.show');

    
});


// ======================== ETUDIANT =========================
Route::middleware(['auth', 'role:etudiant'])->group(function () {

    Route::get('/etudiants/dashboards', [EtudiantController::class, 'dashboard'])->name('etudiants.dashboards');


    // Gestion de la demande
    Route::get('/demande-logement/create', [DemandeLogementController::class, 'create'])
        ->name('demande-logement.create');

    //Route::get('/etudiants/home', [EtudiantController::class, 'show'])->name('etudiants.home');
    Route::post('/demande-logement', [DemandeLogementController::class, 'store'])
        ->name('demande-logement.store');

    Route::get('/etat-demande', [DemandeLogementController::class, 'etat'])
        ->name('demande-logement.etat');

    // Voir sa chambre
    Route::get('/ma-chambre', [ChambreController::class, 'voirChambre'])
        ->name('etudiant.ma.chambre');
    // Paiements
     

    Route::get('/paiement', [PaiementController::class, 'create'])->name('paiement.form');
    Route::post('/paiement', [PaiementController::class, 'store'])->name('paiement.store');
    Route::get('/paiement/choix', [PaiementController::class, 'choix'])->name('paiement.choix');
    Route::get('/paiement/inscription', [PaiementController::class, 'inscriptionForm'])->name('paiement.inscription');






    Route::get('/profil', [EtudiantController::class, 'profil'])->name('etudiant.profil');
    Route::get('//mes-paiements', [EtudiantController::class, 'paiement'])->name('etudiant.paiement');
    Route::get('/scolarite', [EtudiantController::class, 'scolarite'])->name('etudiant.scolarite');

    Route::post('/etudiant/photo/upload', [EtudiantController::class, 'uploadPhoto'])
    ->name('etudiant.photo.upload');

    
});
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('periodes', PeriodeDemandeController::class)->only(['index', 'create', 'store']);
    Route::get('/inscriptions', [InscriptionController::class, 'index'])->name('inscriptions.index');

});







