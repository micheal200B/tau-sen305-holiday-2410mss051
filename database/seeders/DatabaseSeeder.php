<?php

namespace Database\Seeders;

use App\Models\{Category, Comment, Post, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(3)->create();
        $users->push(User::factory()->create(['name' => 'Demo User', 'email' => 'demo@example.com']));

        $categories = collect(['Technology', 'Education', 'Sports', 'Lifestyle'])
            ->map(fn ($n) => Category::create(['name' => $n, 'slug' => strtolower($n)]));

        foreach (range(1, 20) as $i) {
            $post = Post::factory()->create(['user_id' => $users->random()->id, 'category_id' => $categories->random()->id]);
            Comment::factory(2)->create(['post_id' => $post->id, 'user_id' => $users->random()->id]);
        }
    }
}
