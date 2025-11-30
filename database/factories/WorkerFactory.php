<?php

namespace Database\Factories;

use App\Models\Position;
use App\Models\Worker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Worker>
 */
class WorkerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Для имени человека
            'name' => $this->faker->firstName(),
            // Для фамилии
            'surname' => $this->faker->lastName(),
            // Для email
            'email' => $this->faker->unique()->safeEmail(),
            // Для возраста (более реалистичный диапазон)
            'age' => $this->faker->numberBetween(18, 80),
            // Для семейного положения
            'is_married' => $this->faker->boolean(50), // 50% вероятности
            'position_id' => Position::factory(), // Создает новую позицию автоматически
        ];
    }
}

