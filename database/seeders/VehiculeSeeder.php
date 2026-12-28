<?php
// FICHIER TEMPORAIRE (données de test) : ne pas commit
namespace Database\Seeders;

use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class VehiculeSeeder extends Seeder
{
    public function run()
    {
        Vehicule::create(['matricule' => '12345-A-6', 'marque' => 'Dacia', 'modele' => 'Logan']);
        Vehicule::create(['matricule' => '54321-B-1', 'marque' => 'Renault', 'modele' => 'Clio']);
    }
}
