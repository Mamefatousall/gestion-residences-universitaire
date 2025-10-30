<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chambre extends Model
{
    use HasFactory;
    protected $primaryKey = 'chambre_id';
    public $incrementing = true;
    protected $keyType = 'int';


    protected $fillable = [
        'numero',
        'type',
        'capacite',
        'disponibilite',
    ];

    // Si tu utilises une table pivot pour assigner les étudiants aux chambres
    public function etudiants()
    {
        return $this->belongsToMany(Etudiant::class, 'chambre_etudiant_id')
                    ->withPivot('date_debut', 'date_fin')
                    ->withTimestamps();
    }
    /*public function demandes()
    {
      return $this->hasMany(DemandeLogement::class,'chambre_id');
    }

    public function demandesAcceptees()
    {
       return $this->hasMany(DemandeLogement::class)->where('statut', 'accepte');
    }*/

    public function placesRestantes()
    {
       $occupants = ChambreEtudiant::where('chambre_id', $this->chambre_id)->count();
       return $this->capacite - $occupants;
   }

}

