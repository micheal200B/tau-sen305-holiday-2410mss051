<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => $name = ucfirst(fake()->unique()->word()), 'slug' => \Illuminate\Support\Str::slug($name)];
    }
}
