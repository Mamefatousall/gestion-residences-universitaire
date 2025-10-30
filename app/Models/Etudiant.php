<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Etudiant extends Authenticatable
{
    use HasFactory, Notifiable;
    use Notifiable;

    protected $table = 'etudiants';
    protected $primaryKey = 'etudiant_id';
    public $incrementing = false;
    protected $keyType = 'int';


    protected $fillable = [
        'etudiant_id','matricule', 'nom', 'prenom', 'sexe', 'ville',
        'telephone', 'email', 'password', 'role', 'statut', 'niveau_etude',
    ];

    protected $hidden = ['password'];

    // ✅ Relation correcte vers la table des demandes
    public function demandes()
    {
        return $this->hasMany(DemandeLogement::class, 'etudiant_id');
    }

    // ✅ Reclamations
    public function reclamations()
    {
        return $this->hasMany(Reclamation::class, 'etudiant_id');
    }

    // ✅ Paiements
    public function paiements()
    {
       return $this->hasMany(Paiement::class, 'etudiant_id', 'etudiant_id');
    }

    // ✅ S’il y a une table pivot `chambre_etudiants`
    public function chambres()
    {
        return $this->belongsToMany(Chambre::class, 'chambre_etudiants', 'etudiant_id', 'chambre_id')
                    ->withPivot('date_debut', 'date_fin')
                    ->withTimestamps();
    }

    // Optionnel : relation inverse vers `users` si tu utilises une clé étrangère
    public function user()
    {
        return $this->belongsTo(User::class, 'etudiant_id'); // si tu as une colonne `user_id`
    }
    public function chambreEtudiant()
    {
      return $this->hasOne(ChambreEtudiant::class, 'etudiant_id', 'etudiant_id');
    }

    public function inscriptions()
    {
       return $this->hasMany(Inscription::class, 'etudiant_id');
    }


}
