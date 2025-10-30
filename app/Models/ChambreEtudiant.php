<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChambreEtudiant extends Model
{
    use HasFactory;

    protected $table = 'chambre_etudiant'; // ✅ le nom exact de ta table
    protected $primaryKey = 'chambre_etudiant_id'; // si tu utilises un ID personnalisé
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'chambre_id',
        'etudiant_id',
        'date_debut',
        'date_fin',
    ];

    // Relations
    public function chambre()
    {
        return $this->belongsTo(Chambre::class, 'chambre_id', 'chambre_id');
    }

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiant_id', 'etudiant_id');
    }
}
