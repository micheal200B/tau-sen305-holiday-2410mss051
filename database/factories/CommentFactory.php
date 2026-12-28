<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return ['post_id' => \App\Models\Post::factory(), 'user_id' => \App\Models\User::factory(), 'body' => fake()->sentence()];
    }
}
