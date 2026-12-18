<?php

namespace Database\Factories;

use App\Models\ClassItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassItem>
 */
class ClassItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition(): array
{
    return [
        'title' => $this->faker->randomElement(['Art & Drawing', 'Color Management', 'Athletic & Dance', 'Language & Speaking']),
        'image' => 'img/classes-1.jpg',
        'teacher_name' => $this->faker->name(),
        'price' => 99.00,
        'age_group' => '3-5 Years',
        'time_slot' => '9-10 AM',
        'capacity' => 30,
    ];
}
}
