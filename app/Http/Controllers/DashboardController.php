<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Vehicule;

class DashboardController extends Controller
{
    public function index()
    {
        $nbVehicules = Vehicule::count();
        $nbDocuments = Document::count();
        $nbExpires = Document::whereDate('date_expiration', '<', today())->count();
        $nbBientot = Document::whereDate('date_expiration', '>=', today())
            ->whereDate('date_expiration', '<=', today()->addDays(30))->count();
        $prochains = Document::orderBy('date_expiration')->take(5)->get();

        return view('dashboard', compact('nbVehicules', 'nbDocuments', 'nbExpires', 'nbBientot', 'prochains'));
    }
}
