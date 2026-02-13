<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Voiture extends Model
{
    use HasFactory;

    protected $fillable = ['modele', 'nb_places', 'employe_id'];

    // La voiture appartient à un employé
    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
    
    // Une voiture est utilisée pour plusieurs trajets
    public function trajets()
    {
        return $this->hasMany(Trajet::class);
    }
}

