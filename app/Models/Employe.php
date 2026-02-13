<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $fillable = ['nom', 'prenom', 'email'];
    // Un employé possède une voiture
    public function voiture()
    {
        return $this->hasOne(Voiture::class);
    }
    // Un employé peut fréquenter plusieurs campus
    public function campuses()
    {
        return $this->belongsToMany(Campus::class, 'campus_employe');
    }
    // Un employé peut être passager de plusieurs trajets via le modèle pivot
    public function trajets()
    {
        return $this->belongsToMany(Trajet::class, 'trajet_employe')
                    ->using(TrajetEmploye::class)
                    ->withPivot('date_inscription');
    }
}
