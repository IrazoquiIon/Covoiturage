<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $table = 'campuses';
    protected $fillable = ['description', 'adresse', 'type'];

    public function employes()
    {
        return $this->belongsToMany(Employe::class, 'campus_employe');
    }
}

