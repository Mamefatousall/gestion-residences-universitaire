<?php

namespace App\Models;
use App\Models\Chambre;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeLogement extends Model
{
    use HasFactory;
    protected $primaryKey = 'demande_logement_id';
    public $incrementing = true;
    protected $keyType = 'int';


    protected function ensureEtudiantExists($etudiantId)
      {
        if (!\App\Models\Etudiant::where('etudiant_id', $etudiantId)->exists()) {
           $user = \App\Models\User::findOrFail($etudiantId);

            \App\Models\Etudiant::create([
            'etudiant_id' => $user->id,
            'nom' => $user->name,
            'email' => $user->email,
            // ajoute les champs obligatoires ici
          ]);
         }
      }



    protected $fillable = [
        'etudiant_id',
        'date_soumission',
        'statut',
        'objet_demande',
        'contenu',
        'certificat_inscription',
        'attestation_medicale',
        'piece_identite',
     ];


   public function etudiant()
   {
      return $this->belongsTo(Etudiant::class, 'etudiant_id');
   }
   public function chambre()
   {
    return $this->belongsTo(Chambre::class, 'chambre_id', 'chambre_id');
   }

   

   

}
