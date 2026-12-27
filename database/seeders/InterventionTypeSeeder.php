<?php

namespace Database\Seeders;

use App\Models\InterventionType;
use Illuminate\Database\Seeder;

class InterventionTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Entretien périodique', 'Vidange', 'Réparation mécanique',
            'Réparation électrique', 'Pneumatiques', 'Carrosserie', 'Diagnostic',
        ] as $libelle) {
            InterventionType::firstOrCreate(['libelle' => $libelle]);
        }
    }
}
