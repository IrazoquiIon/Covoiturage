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
        // Créer 10 employé avec chacun entre 1 et 2 voitures associées
        Employe::factory()
            ->count(10)
            ->has(Voiture::factory()->count(rand(0, 2)), 'voitures')
            ->create();
    }
}
