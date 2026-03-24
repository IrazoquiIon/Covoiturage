<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Employe;

class EmployeHasCampus
{
    public function handle(Request $request, Closure $next)
    {
        $employe = Employe::find($request->route('employe'));

        if (!$employe || $employe->campuses()->count() === 0) {
            return redirect()->route('employes.index')
                             ->with('error', 'Cet employé n\'appartient à aucun campus.');
        }

        return $next($request);
    }
}