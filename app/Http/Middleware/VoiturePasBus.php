<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Voiture;

class VoiturePasBus
{
    public function handle(Request $request, Closure $next)
    {
        $voiture = Voiture::find($request->route('voiture'));

        if (!$voiture || $voiture->nb_places >= 8) {
            return redirect()->back()
                             ->with('bus_error', 'Visualisation des bus en cours');
        }

        return $next($request);
    }
}