<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Voiture;
use App\Models\Employe;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Voiture>
 */
class VoitureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Voiture::class;

    public function definition(): array
    {
        return [
            'modele' => $this->faker->word(),
            'nb_places' => $this->faker->numberBetween(2, 7),
            'employe_id' => Employe::factory(), 
        ];
    }
}
