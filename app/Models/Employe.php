<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'prenom', 'email'];

    // Un employé possède une ou plusieurs voitures
    public function voitures()
    {
        return $this->hasMany(Voiture::class, 'employe_id');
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

    // Renvoie le nombre de voitures associées à cet employé
    public function nombreVoitures()
    {
        return $this->voitures()->count();  
    }
}
