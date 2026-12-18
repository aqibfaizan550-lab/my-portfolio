<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'School Bus',
            'description' => 'Eirmod sed ipsum dolor sit rebum magna erat lorem kasd vero ipsum sit',
            'icon' => 'fa-bus-alt',
            'color_class' => 'bg-primary',
        ];
    }
}
