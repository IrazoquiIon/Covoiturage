<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Employe;

class EmployeHasVoiture
{
    public function handle(Request $request, Closure $next)
    {
        $employe = Employe::find($request->route('employe'));

        if (!$employe || $employe->countVoitures() === 0) {
            return redirect()->route('voitures.create.pour', $employe->id);
        }

        return $next($request);
    }
}
