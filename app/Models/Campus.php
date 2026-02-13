<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $table = 'campuses';
    protected $fillable = ['description', 'adresse', 'type'];

    // Un campus appartient à plusieurs employés
    public function employes()
    {
        return $this->belongsToMany(Employe::class, 'campus_employe');
    }

    // Un campus peut être le point de départ de plusieurs trajets
    public function trajetsDepart()
    {
        return $this->hasMany(Trajet::class, 'campus_depart_id');
    }

    // Un campus peut être le point d'arrivée de plusieurs trajets
    public function trajetsArrivee()
    {
        return $this->hasMany(Trajet::class, 'campus_arrivee_id');
    }   
}

