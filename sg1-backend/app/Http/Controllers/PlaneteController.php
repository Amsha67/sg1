<?php

namespace App\Http\Controllers;

use App\Models\Planete;

class PlaneteController extends Controller
{
    // GET /api/planetes/{planete} : la planete avec ses pnj
    // Laravel retrouve la planete tout seul avec l'id de l'url (route model binding)
    // si l'id n'existe pas, il renvoie directement une 404
    public function show(Planete $planete)
    {
        return response()->json($planete->load('pnjs'));
    }
}
