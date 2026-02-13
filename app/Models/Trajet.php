<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
    protected $fillable = [
        'date_time_depart', 
        'date_time_arrivee', 
        'voiture_id', 
        'campus_depart_id', 
        'campus_arrivee_id'
    ];

    // Relation vers la voiture utilisée pour ce trajet
    public function voiture()
    {
        return $this->belongsTo(Voiture::class);
    }

    // Relation vers le campus de départ
    public function campusDepart()
    {
        return $this->belongsTo(Campus::class, 'campus_depart_id');
    }

    // Relation vers le campus d'arrivée
    public function campusArrivee()
    {
        return $this->belongsTo(Campus::class, 'campus_arrivee_id');
    }
    
    // Relation avec les passagers utilisant le modèle pivot spécifique
    public function passagers()
    {
        return $this->belongsToMany(Employe::class, 'trajet_employe')
                    ->using(TrajetEmploye::class)
                    ->withPivot('date_inscription');
    }
}
