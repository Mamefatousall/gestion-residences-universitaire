<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    use HasFactory;
    protected $primaryKey = 'reclamation_id';

    protected $fillable = ['description', 'status', 'etudiant_id'];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class,'etudiant_id');
    }
}

