<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrajetEmploye extends Pivot
{
    protected $table = 'trajet_employe';

    protected $fillable = [
        'trajet_id',
        'employe_id',
        'date_inscription'
    ];

}

