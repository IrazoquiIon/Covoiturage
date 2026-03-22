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

    // Compte les voitures de l'employé
    public function countVoitures(): int
    {
        return $this->voitures()->count();
    }

    // Vérifie si l'employé possède un véhicule d'un modèle donné (ex: "Ferrari")
    public function checkModele(string $modele): bool
    {
        return $this->voitures()
            ->where('modele', 'LIKE', '%' . $modele . '%')
            ->exists();
    }

    // Retourne le statut de l'employé selon son nombre de voitures
    public function getStatut(): string
    {
        $nb = $this->countVoitures();

        if ($nb === 0) {
            return 'Pas conducteur';
        } elseif ($nb === 1) {
            return 'Conducteur';
        } else {
            return 'Conducteur très actif';
        }
    }
}
