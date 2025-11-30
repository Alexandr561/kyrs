<?php

namespace Database\Factories;

use App\Models\Worker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Worker>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Для телефона
            'phone' => $this->faker->phoneNumber(),
            // Для должности
            'position' => $this->faker->jobTitle(),
            // Для биографии
            'bio' => $this->faker->paragraphs(3, true),
            // Для аватара (путь к файлу или URL)
            'avatar' => $this->faker->optional()->imageUrl(200, 200, 'people'),
            // Для связи с работником (worker_id)
            'worker_id' => Worker::inRandomOrder()->first()->id ?? Worker::factory(),
        ];
    }
}

