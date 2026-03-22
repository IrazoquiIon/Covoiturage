<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employe;
use App\Models\Voiture;


class EmployeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crée 10 employés
        $employes = Employe::factory()->count(100)->create();

        // Pour chaque employé, on lui attribue 0, 1 ou 2 voitures aléatoirement
        foreach ($employes as $employe) {
            $nbVoitures = rand(0, 2);

            if ($nbVoitures > 0) {
                Voiture::factory()->count($nbVoitures)->create([
                    'employe_id' => $employe->id,
                ]);
            }
        }
    }
}
