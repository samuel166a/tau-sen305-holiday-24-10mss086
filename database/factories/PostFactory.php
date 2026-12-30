<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $status = fake()->randomElement(['published', 'published', 'published', 'draft']);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title) . '-' . Str::lower(Str::random(4)),
            'body' => collect(fake()->paragraphs(5))->implode("\n\n"),
            'status' => $status,
            'published_at' => $status === 'published' ? fake()->dateTimeBetween('-30 days', 'now') : null,
        ];
    }
}